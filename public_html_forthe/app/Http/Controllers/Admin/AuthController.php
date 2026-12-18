<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AssetRegistration;
use App\Models\JobRecruiter;
use App\Models\PropertyRegistration;
use App\Models\User;
use App\Models\UserVendorDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Show login page.
     */
    public function login(Request $request)
    {
        $redirectUrl = $request->query('redirect');

        if (
            $redirectUrl &&
            str_starts_with($redirectUrl, url('/'))
        ) {
            session([
                'login_redirect_url' => $redirectUrl,
            ]);
        } else {
            session()->forget('login_redirect_url');
        }

        $roleCategories = \App\Models\RoleCategory::where('status', true)
            ->with(['roles' => function ($q) {
                $q->where('status', true);
            }])
            ->orderBy('id')
            ->get();

        return view('admin.auth.login', compact('roleCategories'));
    }

    /**
     * Login for all roles.
     */
    public function loginCheck(Request $request)
    {
        // 0. Handle Google Multi-Role Selection (No Password Required)
        if ($request->filled('is_google_multi_role') && $request->filled('selected_user_id')) {
            $targetUser = User::find((int) $request->selected_user_id);
            if ($targetUser) {
                if (!$targetUser->status) {
                    return redirect()->route('login')->with('info', 'Your account is pending admin approval. You can log in once approved by the admin.');
                }

                $isJobSeekerRole = $targetUser->roles()
                    ->where('roles.slug', 'job-seeker')
                    ->wherePivot('status', 1)
                    ->where('roles.status', 1)
                    ->exists();

                if ($isJobSeekerRole) {
                    Auth::guard('job_seeker')->login($targetUser, true);
                } else {
                    Auth::login($targetUser, true);
                }

                $request->session()->regenerate();

                if ($isJobSeekerRole) {
                    return redirect()->route('frontend.job.marketplace')->with('success', 'Logged in successfully with Google.');
                }
                return redirect()->route('dashboard')->with('success', 'Logged in successfully with Google.');
            }
        }

        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Email is required.',
            'email.email' => 'Enter a valid email address.',
            'password.required' => 'Password is required.',
        ]);

        // 1. Fetch all user accounts matching this email
        $userAccounts = User::where('email', $request->email)->get();

        if ($userAccounts->isEmpty()) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'Email does not exist.',
                ]);
        }

        // Find a user account with valid password match
        $validUser = null;
        foreach ($userAccounts as $acc) {
            if ($acc->password && Hash::check($request->password, $acc->password)) {
                $validUser = $acc;
                break;
            }
        }

        // If no password matched
        if (!$validUser) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'password' => 'Incorrect password.',
                ]);
        }

        // Check if any account is Super Admin
        $superAdminUser = $userAccounts->first(function ($u) {
            return ($u->user_slug === 'super-admin')
                || ($u->registration_type === 'super_admin')
                || $u->roles()->where('roles.slug', 'super-admin')->exists();
        });

        if ($superAdminUser) {
            Auth::login($superAdminUser);
            $request->session()->regenerate();
            return redirect()->route('dashboard')->with('success', 'Login successful.');
        }

        // Target user selection
        $targetUser = null;

        // If user submitted form from the Multi-Role Selector Modal
        if ($request->filled('selected_user_id')) {
            $targetUser = $userAccounts->firstWhere('id', (int) $request->selected_user_id);
        }

        // If only 1 account exists for this email
        if (!$targetUser && $userAccounts->count() === 1) {
            $targetUser = $userAccounts->first();
        }

        // If multiple accounts exist and user hasn't selected one yet -> trigger Multi-Role Modal
        if (!$targetUser && $userAccounts->count() > 1) {
            $rolesList = [];
            $roleDisplayNames = [
                'property_owner' => 'Property Owner',
                'property-owner' => 'Property Owner',
                'property_buyer' => 'Property Buyer',
                'property-buyer' => 'Property Buyer',
                'property_broker' => 'Property Broker',
                'property-broker' => 'Property Broker',
                'property_consultant' => 'Property Consultant',
                'property-consultant' => 'Property Consultant',
                'hotel_operator' => 'Hotel Operator',
                'hotel-operator' => 'Hotel Operator',
                'hotel_developer' => 'Hotel Developer',
                'hotel-developer' => 'Hotel Developer',
                'investor' => 'Investor',

                'asset_seller' => 'Asset Seller',
                'asset-seller' => 'Asset Seller',
                'asset_buyer' => 'Asset Buyer',
                'asset-buyer' => 'Asset Buyer',
                'asset_dealer' => 'Asset Dealer',
                'asset-dealer' => 'Asset Dealer',
                'asset_consultant' => 'Asset Consultant',
                'asset-consultant' => 'Asset Consultant',
                'hotel_owner' => 'Hotel Owner',
                'hotel-owner' => 'Hotel Owner',
                'manufacturer' => 'Manufacturer',
                'distributor' => 'Distributor',
                'procurement_consultant' => 'Procurement Consultant',

                'job_recruiter' => 'Job Recruiter',
                'job-recruiter' => 'Job Recruiter',
                'recruiter' => 'Job Recruiter',
                'job_seeker' => 'Job Seeker',
                'job-seeker' => 'Job Seeker',
                'vendor' => 'Vendor Service Provider',
            ];

            foreach ($userAccounts as $acc) {
                $roleSlug = $acc->registration_type ?: $acc->user_slug;
                $roleName = $roleDisplayNames[$roleSlug] ?? ucwords(str_replace(['_', '-'], ' ', $roleSlug));
                $rolesList[] = [
                    'id' => $acc->id,
                    'role_name' => $roleName,
                    'role_slug' => $roleSlug,
                    'status' => $acc->status,
                ];
            }

            return back()
                ->withInput($request->only('email'))
                ->with('multiple_roles_found', true)
                ->with('login_source', 'password')
                ->with('available_user_roles', $rolesList)
                ->with('saved_password', $request->password);
        }

        if (!$targetUser) {
            $targetUser = $validUser;
        }

        // Check user status & review status
        if (!$targetUser->status) {
            $propReg = PropertyRegistration::where('auth_id', $targetUser->id)->first();
            $assetReg = AssetRegistration::where('auth_id', $targetUser->id)->first();
            $reviewStatus = $propReg->review_status ?? ($assetReg->review_status ?? 'new');

            if ($reviewStatus === 'rejected') {
                return back()
                    ->withInput($request->only('email'))
                    ->withErrors([
                        'email' => 'Your registration has been rejected by admin. You cannot log in.',
                    ]);
            }

            return redirect()
                ->route('login')
                ->with('info', 'Your account is pending admin approval. You can log in once approved by the admin.');
        }

        $hasActiveRole = $targetUser->roles()
            ->wherePivot('status', true)
            ->where('roles.status', true)
            ->exists();

        if (!$hasActiveRole) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'No active role is assigned to your account.',
                ]);
        }

        Auth::login($targetUser);
        $request->session()->regenerate();

        $redirectUrl = session()->pull('login_redirect_url');

        if (
            $redirectUrl &&
            str_starts_with($redirectUrl, url('/'))
        ) {
            return redirect()
                ->to($redirectUrl)
                ->with('success', 'Login successful.');
        }

        return redirect()
            ->route('dashboard')
            ->with('success', 'Login successful.');
    }

    /**
     * Show common dashboard.
     */
    public function dashboard()
    {
        $user = Auth::user()->load([
            'roles.roleCategory' => function ($query) {
                $query->where('status', true);
            },
        ]);

        return view('admin.dashboard.index', compact('user'));
    }

    /**
     * Logout current user.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('logout_success', 'Logout successfully.');
    }
}