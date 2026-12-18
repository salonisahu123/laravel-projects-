<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\AssetBuyer;
use App\Models\AssetRegistration;
use App\Models\AssetSeller;
use App\Models\JobRecruiter;
use App\Models\JobSeeker;
use App\Models\PropertyRegistration;
use App\Models\Role;
use App\Models\User;
use App\Models\UserVendorDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class JobSeekerGoogleController extends Controller
{
    public function login()
    {
        return view('frontend.job-seeker.login');
    }

    public function redirectToGoogle(Request $request)
    {
        if ($request->filled('role')) {
            session(['google_selected_role' => $request->query('role')]);
        }
        if ($request->filled('company_name')) {
            session(['google_company_name' => $request->query('company_name')]);
        }
        if ($request->filled('mobile')) {
            session(['google_mobile' => $request->query('mobile')]);
        }
        if ($request->filled('password')) {
            session(['google_password' => $request->query('password')]);
        }

        return Socialite::driver('google')
            ->redirectUrl(route('job-seeker.google.callback'))
            ->with(['prompt' => 'select_account'])
            ->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')
                ->redirectUrl(route('job-seeker.google.callback'))
                ->user();

            $email = $googleUser->getEmail();

            if (!$email) {
                return redirect()
                    ->route('login')
                    ->with('error', 'Email not found from Google account.');
            }

            $selectedRoleSlug = session('google_selected_role');
            $companyName = session('google_company_name', 'N/A');
            $mobile = session('google_mobile', 'N/A');
            $googlePassword = session('google_password');

            // Fetch all existing user accounts registered with this Google email
            $existingAccounts = User::where('email', $email)->get();

            // ============================================================
            // 1. RETURNING USER FLOW (No Registration Modal Session Set)
            // ============================================================
            if (!$selectedRoleSlug) {
                if ($existingAccounts->isEmpty()) {
                    return redirect()
                        ->route('login')
                        ->with('error', 'No registered account found for this Google email (' . $email . '). Please register your account below.');
                }

                // If 1 single account exists for this Google email -> Direct Login!
                if ($existingAccounts->count() === 1) {
                    $user = $existingAccounts->first();
                    $isSuperAdmin = ($user->user_slug === 'super-admin') || $user->roles()->where('roles.slug', 'super-admin')->exists();

                    if (!$isSuperAdmin && !$user->status) {
                        $propReg = PropertyRegistration::where('auth_id', $user->id)->first();
                        $assetReg = AssetRegistration::where('auth_id', $user->id)->first();
                        $reviewStatus = $propReg->review_status ?? ($assetReg->review_status ?? 'new');

                        if ($reviewStatus === 'rejected') {
                            return redirect()
                                ->route('login')
                                ->with('error', 'Your registration has been rejected by admin. You cannot log in.');
                        }

                        return redirect()
                            ->route('login')
                            ->with('info', 'Your account is pending admin approval. You can log in once approved by the admin.');
                    }

                    $user->update([
                        'google_id' => $googleUser->getId(),
                        'login_type' => 'google',
                        'avatar' => $googleUser->getAvatar(),
                    ]);

                    $isJobSeekerRole = $user->roles()
                        ->where('roles.slug', 'job-seeker')
                        ->wherePivot('status', 1)
                        ->where('roles.status', 1)
                        ->exists();

                    if ($isJobSeekerRole) {
                        Auth::guard('job_seeker')->login($user, true);
                    } else {
                        Auth::login($user, true);
                    }

                    request()->session()->regenerate();

                    if ($isJobSeekerRole) {
                        return redirect()->route('frontend.job.marketplace')->with('success', 'Logged in successfully with Google.');
                    }
                    return redirect()->route('dashboard')->with('success', 'Logged in successfully with Google.');
                }

                // If multiple accounts exist for this Google email -> Trigger Multi-Role Account Selector Modal!
                $rolesList = [];
                $roleDisplayNames = [
                    'property_owner' => 'Property Owner', 'property-owner' => 'Property Owner',
                    'property_buyer' => 'Property Buyer', 'property-buyer' => 'Property Buyer',
                    'property_broker' => 'Property Broker', 'property-broker' => 'Property Broker',
                    'property_consultant' => 'Property Consultant', 'property-consultant' => 'Property Consultant',
                    'hotel_operator' => 'Hotel Operator', 'hotel-operator' => 'Hotel Operator',
                    'hotel_developer' => 'Hotel Developer', 'hotel-developer' => 'Hotel Developer',
                    'investor' => 'Investor', 'asset_seller' => 'Asset Seller', 'asset-seller' => 'Asset Seller',
                    'asset_buyer' => 'Asset Buyer', 'asset-buyer' => 'Asset Buyer',
                    'asset_dealer' => 'Asset Dealer', 'asset-dealer' => 'Asset Dealer',
                    'asset_consultant' => 'Asset Consultant', 'asset-consultant' => 'Asset Consultant',
                    'hotel_owner' => 'Hotel Owner', 'hotel-owner' => 'Hotel Owner',
                    'manufacturer' => 'Manufacturer', 'distributor' => 'Distributor',
                    'procurement_consultant' => 'Procurement Consultant',
                    'job_recruiter' => 'Job Recruiter', 'job-recruiter' => 'Job Recruiter',
                    'job_seeker' => 'Job Seeker', 'job-seeker' => 'Job Seeker',
                    'vendor' => 'Vendor Service Provider',
                ];

                foreach ($existingAccounts as $acc) {
                    $rSlug = $acc->registration_type ?: $acc->user_slug;
                    $rName = $roleDisplayNames[$rSlug] ?? ucwords(str_replace(['_', '-'], ' ', $rSlug));
                    $rolesList[] = [
                        'id' => $acc->id,
                        'role_name' => $rName,
                        'role_slug' => $rSlug,
                        'status' => $acc->status,
                    ];
                }

                return redirect()
                    ->route('login')
                    ->with('multiple_roles_found', true)
                    ->with('login_source', 'google')
                    ->with('google_user_email', $email)
                    ->with('available_user_roles', $rolesList);
            }

            // ============================================================
            // 2. NEW REGISTRATION FLOW (Registration Modal Session Set)
            // ============================================================
            $roleSlug = match ($selectedRoleSlug) {
                'hotel-operator-prop', 'hotel-operator-asset' => 'hotel-operator',
                'job-recruiter' => 'recruiter',
                default => $selectedRoleSlug,
            };

            $regType = match ($selectedRoleSlug) {
                'property-owner' => 'property_owner',
                'property-buyer' => 'property_buyer',
                'property-broker' => 'property_broker',
                'property-consultant' => 'property_consultant',
                'hotel-operator-prop', 'hotel-operator' => 'hotel_operator',
                'hotel-developer' => 'hotel_developer',
                'investor' => 'investor',

                'asset-seller' => 'asset_seller',
                'asset-buyer' => 'asset_buyer',
                'asset-dealer' => 'asset_dealer',
                'asset-consultant', 'procurement-consultant' => 'asset_consultant',
                'hotel-owner' => 'hotel_owner',
                'manufacturer' => 'manufacturer',
                'distributor' => 'distributor',

                'job-recruiter', 'recruiter', 'employer', 'hr-manager', 'placement-agency' => 'job_recruiter',
                'job-seeker' => 'job_seeker',
                'vendor', 'vendor-services' => 'vendor',
                default => str_replace('-', '_', $selectedRoleSlug),
            };

            // Strict lookup for existing user row matching EMAIL and THIS SPECIFIC REGISTRATION TYPE / ROLE SLUG
            $user = User::where('email', $email)
                ->where(function ($q) use ($regType, $roleSlug, $selectedRoleSlug) {
                    $q->where('registration_type', $regType)
                      ->orWhere('registration_type', str_replace('_', '-', $regType))
                      ->orWhere('user_slug', $roleSlug)
                      ->orWhere('user_slug', $selectedRoleSlug);
                })
                ->first();

            if ($user) {
                $isSuperAdmin = ($user->user_slug === 'super-admin') || $user->roles()->where('roles.slug', 'super-admin')->exists();

                if (!$isSuperAdmin && !$user->status) {
                    $propReg = PropertyRegistration::where('auth_id', $user->id)->first();
                    $assetReg = AssetRegistration::where('auth_id', $user->id)->first();
                    $reviewStatus = $propReg->review_status ?? ($assetReg->review_status ?? 'new');

                    if ($reviewStatus === 'rejected') {
                        session()->forget(['google_selected_role', 'google_company_name', 'google_mobile', 'google_password']);
                        return redirect()
                            ->route('login')
                            ->with('error', 'Your registration has been rejected by admin. You cannot log in.');
                    }

                    session()->forget(['google_selected_role', 'google_company_name', 'google_mobile', 'google_password']);
                    return redirect()
                        ->route('login')
                        ->with('info', 'Your account is pending admin approval. You can log in once approved by the admin.');
                }

                $updateData = [
                    'google_id' => $googleUser->getId(),
                    'login_type' => 'google',
                    'avatar' => $googleUser->getAvatar(),
                ];

                if (!$user->password && $googlePassword) {
                    $updateData['password'] = Hash::make($googlePassword);
                }

                $user->update($updateData);
            } else {
                // No user row exists for this email and role combination -> Create NEW role account entry!
                $isSuperAdminRole = ($roleSlug === 'super-admin');
                $isJobSeekerRole = ($roleSlug === 'job-seeker');
                
                // Super Admin and Job Seekers start active; other registration roles start as status = 0 (Pending/New)
                $initialStatus = ($isSuperAdminRole || $isJobSeekerRole) ? 1 : 0;
                $initialReviewStatus = ($isSuperAdminRole || $isJobSeekerRole) ? 'approved' : 'new';

                // Create New User row for this email & role combination
                $user = User::create([
                    'name' => $googleUser->getName() ?? 'User',
                    'email' => $email,
                    'password' => $googlePassword ? Hash::make($googlePassword) : null,
                    'google_id' => $googleUser->getId(),
                    'login_type' => 'google',
                    'avatar' => $googleUser->getAvatar(),
                    'status' => $initialStatus,
                    'registration_type' => $regType,
                    'user_slug' => $selectedRoleSlug,
                ]);

                $role = Role::where('slug', $roleSlug)->first()
                    ?? Role::where('slug', $selectedRoleSlug)->first()
                    ?? Role::where('slug', 'job-seeker')->first();

                if ($role) {
                    $user->roles()->syncWithoutDetaching([
                        $role->id => ['status' => $initialStatus],
                    ]);
                }

                // Create registration / profile entries based on role
                $nameParts = explode(' ', trim($googleUser->getName() ?? 'User'), 2);
                $firstName = $nameParts[0] ?? 'User';
                $lastName = $nameParts[1] ?? '';

                // Job Seeker
                if ($roleSlug === 'job-seeker') {
                    if (!JobSeeker::where('auth_id', $user->id)->exists()) {
                        JobSeeker::create([
                            'auth_id' => $user->id,
                            'first_name' => $firstName,
                            'last_name' => $lastName,
                            'email' => $email,
                            'status' => 1,
                        ]);
                    }
                }

                // Job Recruiter
                if (in_array($roleSlug, ['job-recruiter', 'recruiter', 'employer', 'hr-manager', 'placement-agency'])) {
                    if (!JobRecruiter::where('auth_id', $user->id)->exists()) {
                        JobRecruiter::create([
                            'auth_id' => $user->id,
                            'first_name' => $firstName,
                            'last_name' => $lastName,
                            'email' => $email,
                            'mobile' => $mobile,
                            'company_name' => $companyName !== 'N/A' ? $companyName : null,
                            'status' => $initialStatus,
                        ]);
                    }
                }

                // Property Roles
                if (in_array($roleSlug, ['property-owner', 'property-buyer', 'property-broker', 'property-consultant', 'hotel-operator', 'hotel-developer', 'investor'])) {
                    if (!PropertyRegistration::where('auth_id', $user->id)->exists()) {
                        PropertyRegistration::create([
                            'auth_id' => $user->id,
                            'name' => $googleUser->getName() ?? 'User',
                            'email' => $email,
                            'mobile' => $mobile,
                            'company_name' => $companyName !== 'N/A' ? $companyName : null,
                            'registration_type' => $regType,
                            'review_status' => $initialReviewStatus,
                            'status' => $initialStatus,
                        ]);
                    }
                }

                // Asset Roles
                if (in_array($roleSlug, ['asset-seller', 'asset-buyer', 'asset-dealer', 'asset-consultant', 'hotel-owner', 'manufacturer', 'distributor', 'procurement-consultant'])) {
                    if (in_array($roleSlug, ['asset-seller', 'manufacturer', 'distributor'])) {
                        if (!AssetSeller::where('auth_id', $user->id)->exists()) {
                            AssetSeller::create([
                                'auth_id' => $user->id,
                                'first_name' => $firstName,
                                'last_name' => $lastName,
                                'email' => $email,
                                'status' => $initialStatus,
                            ]);
                        }
                    } else {
                        if (!AssetBuyer::where('auth_id', $user->id)->exists()) {
                            AssetBuyer::create([
                                'auth_id' => $user->id,
                                'first_name' => $firstName,
                                'last_name' => $lastName,
                                'email' => $email,
                                'status' => $initialStatus,
                            ]);
                        }
                    }

                    if (!AssetRegistration::where('auth_id', $user->id)->exists()) {
                        AssetRegistration::create([
                            'auth_id' => $user->id,
                            'name' => $googleUser->getName() ?? 'User',
                            'email' => $email,
                            'mobile' => $mobile,
                            'company_name' => $companyName !== 'N/A' ? $companyName : null,
                            'registration_type' => $regType,
                            'review_status' => $initialReviewStatus,
                            'status' => $initialStatus,
                        ]);
                    }
                }

                // Vendor Role
                if ($roleSlug === 'vendor') {
                    if (!UserVendorDetail::where('auth_id', $user->id)->exists()) {
                        UserVendorDetail::create([
                            'auth_id' => $user->id,
                            'vendor_name' => ($companyName !== 'N/A') ? $companyName : ($googleUser->getName() ?? 'Vendor'),
                            'contact_person' => $googleUser->getName() ?? 'Vendor',
                            'email' => $email,
                            'mobile_number' => $mobile,
                            'company_name' => $companyName !== 'N/A' ? $companyName : null,
                            'status' => $initialStatus,
                        ]);
                    }
                }

                // If role requires approval (status = 0), redirect to login page with notice instead of logging in
                if (!$initialStatus) {
                    session()->forget(['google_selected_role', 'google_company_name', 'google_mobile', 'google_password']);
                    return redirect()
                        ->route('login')
                        ->with('info', 'Your account is pending admin approval. You can log in once approved by the admin.');
                }
            }

            // Log in approved/active user
            $isJobSeekerRole = $user->roles()
                ->where('roles.slug', 'job-seeker')
                ->wherePivot('status', 1)
                ->where('roles.status', 1)
                ->exists();

            if ($isJobSeekerRole) {
                Auth::guard('job_seeker')->login($user, true);
            } else {
                Auth::login($user, true);
            }

            session()->forget(['google_selected_role', 'google_company_name', 'google_mobile', 'google_password']);
            request()->session()->regenerate();

            if ($isJobSeekerRole) {
                return redirect()->route('frontend.job.marketplace')->with('success', 'Logged in successfully with Google.');
            }

            return redirect()->route('dashboard')->with('success', 'Logged in successfully with Google.');

        } catch (\Exception $e) {
            session()->forget(['google_selected_role', 'google_company_name', 'google_mobile', 'google_password']);
            return redirect()
                ->route('login')
                ->with('error', 'Google login failed: ' . $e->getMessage());
        }
    }

    public function logout()
    {
        Auth::guard('job_seeker')->logout();
        Auth::logout();

        return redirect()
            ->route('login')
            ->with('success', 'Logged out successfully.');
    }
}