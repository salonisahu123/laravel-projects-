<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AssetRegistration;
use App\Models\District;
use App\Models\JobRecruiter;
use App\Models\PropertyRegistration;
use App\Models\State;
use App\Models\User;
use App\Models\UserVendorDetail;
use App\Models\VendorCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function index()
    {
        $isWebUser = Auth::guard('web')->check();
        $user = $isWebUser
            ? Auth::guard('web')->user()
            : Auth::guard('job_seeker')->user();

        // Check if password exists in users table
        $hasPassword = !empty($user?->password);

        $activeRoles = $user?->roles
            ? $user->roles->filter(fn ($r) => $r->status && ($r->pivot->status ?? false))->values()
            : collect();

        $roleSlugs = $activeRoles->pluck('slug')->toArray();
        $isSuperAdmin = in_array('super-admin', $roleSlugs) || $user->user_slug === 'super-admin';

        // Detect primary category
        $isPropertyRole = (bool) array_intersect([
            'property-owner', 'property-buyer', 'property-broker',
            'property-consultant', 'hotel-operator', 'hotel-developer', 'investor'
        ], $roleSlugs);

        $isAssetRole = (bool) array_intersect([
            'asset-seller', 'asset-buyer', 'asset-dealer', 'asset-consultant',
            'hotel-owner', 'manufacturer', 'distributor', 'procurement-consultant'
        ], $roleSlugs);

        $isRecruiterRole = (bool) array_intersect([
            'job-recruiter', 'recruiter', 'employer', 'hr-manager', 'placement-agency'
        ], $roleSlugs);

        $isVendorRole = in_array('vendor', $roleSlugs);

        $isJobSeekerRole = in_array('job-seeker', $roleSlugs)
            || in_array('job_seeker', $roleSlugs)
            || Auth::guard('job_seeker')->check()
            || ($user?->registration_type === 'job_seeker' || $user?->registration_type === 'job-seeker')
            || ($user?->user_slug === 'job_seeker' || $user?->user_slug === 'job-seeker');

        if ($isJobSeekerRole) {
            return view('admin.my-profile.index', compact('user', 'hasPassword', 'isSuperAdmin'));
        }

        $states = State::where('status', true)->orderBy('name')->get();
        $districts = collect();
        $vendorCategories = collect();

        $propertyRegistration = null;
        $assetRegistration = null;
        $jobRecruiter = null;
        $vendorDetail = null;

        if ($isPropertyRole) {
            $propertyRegistration = PropertyRegistration::where('auth_id', $user->id)->first();
            if ($propertyRegistration) {
                if ($propertyRegistration->mobile === 'N/A') $propertyRegistration->mobile = '';
                if ($propertyRegistration->company_name === 'N/A') $propertyRegistration->company_name = '';
                if ($propertyRegistration->city === 'N/A') $propertyRegistration->city = '';
            }
        } elseif ($isAssetRole) {
            $assetRegistration = AssetRegistration::where('auth_id', $user->id)->first();
            if ($assetRegistration) {
                if ($assetRegistration->mobile === 'N/A') $assetRegistration->mobile = '';
                if ($assetRegistration->company_name === 'N/A') $assetRegistration->company_name = '';
                if ($assetRegistration->city === 'N/A') $assetRegistration->city = '';
            }
        } elseif ($isRecruiterRole) {
            $jobRecruiter = JobRecruiter::where('auth_id', $user->id)->first();
            if ($jobRecruiter) {
                if ($jobRecruiter->mobile === 'N/A' || $jobRecruiter->phone === 'N/A') {
                    $jobRecruiter->mobile = '';
                    $jobRecruiter->phone = '';
                }
                if ($jobRecruiter->company_name === 'N/A') $jobRecruiter->company_name = '';
                if ($jobRecruiter->city === 'N/A') $jobRecruiter->city = '';
            }
        } elseif ($isVendorRole) {
            $vendorCategories = VendorCategory::where('status', true)->orderBy('name')->get();
            $vendorDetail = UserVendorDetail::where('auth_id', $user->id)->first();
            if ($vendorDetail) {
                if ($vendorDetail->mobile_number === 'N/A') $vendorDetail->mobile_number = '';
            }
        }

        // Always check old('state_id') first (from validation redirect) then saved model state_id
        $selectedStateId = old('state_id')
            ?: ($propertyRegistration?->state_id
                ?? $assetRegistration?->state_id
                ?? $jobRecruiter?->state_id
                ?? $vendorDetail?->state_id);

        if ($selectedStateId) {
            $districts = District::where('state_id', $selectedStateId)->orderBy('name')->get();
        }

        return view('admin.profile.index', compact(
            'user',
            'hasPassword',
            'isSuperAdmin',
            'isPropertyRole',
            'isAssetRole',
            'isRecruiterRole',
            'isVendorRole',
            'states',
            'districts',
            'vendorCategories',
            'propertyRegistration',
            'assetRegistration',
            'jobRecruiter',
            'vendorDetail'
        ));
    }

    public function update(Request $request)
    {
        $isWebUser = Auth::guard('web')->check();
        $user = $isWebUser
            ? Auth::guard('web')->user()
            : Auth::guard('job_seeker')->user();

        // Check if password exists in users table
        $hasPassword = !empty($user?->password);

        $activeRoles = $user?->roles
            ? $user->roles->filter(fn ($r) => $r->status && ($r->pivot->status ?? false))->values()
            : collect();

        $roleSlugs = $activeRoles->pluck('slug')->toArray();

        $isPropertyRole = (bool) array_intersect([
            'property-owner', 'property-buyer', 'property-broker',
            'property-consultant', 'hotel-operator', 'hotel-developer', 'investor'
        ], $roleSlugs);

        $isAssetRole = (bool) array_intersect([
            'asset-seller', 'asset-buyer', 'asset-dealer', 'asset-consultant',
            'hotel-owner', 'manufacturer', 'distributor', 'procurement-consultant'
        ], $roleSlugs);

        $isRecruiterRole = (bool) array_intersect([
            'job-recruiter', 'recruiter', 'employer', 'hr-manager', 'placement-agency'
        ], $roleSlugs);

        $isVendorRole = in_array('vendor', $roleSlugs);

        $customMessages = [
            'name.required' => 'The full name field is required.',
            'first_name.required' => 'The full name field is required.',
            'vendor_name.required' => 'The vendor name field is required.',
            'mobile.required' => 'The mobile field is required.',
            'mobile_number.required' => 'The mobile field is required.',
            'phone.required' => 'The mobile field is required.',
            'current_password.required' => 'The current password field is required.',
            'password.required' => 'The password field is required.',
            'password.min' => 'The password field must be at least 6 characters.',
            'password.confirmed' => 'The password confirmation does not match.',
            'state_id.required' => 'The state field is required.',
            'district_id.required' => 'The district field is required.',
        ];

        // Handle Profile Image Upload
        if ($request->hasFile('profile_image')) {
            $file = $request->file('profile_image');
            $filename = time() . '_' . $file->getClientOriginalName();
            
            $folder = 'admin';
            if ($isPropertyRole) $folder = 'hotel-property';
            elseif ($isAssetRole) $folder = 'hotel-asset';
            elseif ($isRecruiterRole) $folder = 'human-talent';
            elseif ($isVendorRole) $folder = 'vendor';

            $destinationPath = public_path("admin/uploads/profiles/{$folder}");
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }
            $file->move($destinationPath, $filename);
            
            $user->profile_image = "admin/uploads/profiles/{$folder}/{$filename}";
            $user->save();
        }

        // 1. Hotel Property Role Profile Update
        if ($isPropertyRole) {
            $rules = [
                'name' => 'required|string|max:150',
                'mobile' => 'required|string|max:20',
                'company_name' => 'nullable|string|max:200',
                'state_id' => 'required|exists:states,id',
                'district_id' => 'required|exists:districts,id',
                'city' => 'nullable|string|max:150',
            ];

            if (!$hasPassword) {
                $rules['password'] = 'required|string|min:6|confirmed';
            } else {
                if ($request->filled('password') || $request->filled('current_password')) {
                    $rules['current_password'] = ['required', 'string', function ($attribute, $value, $fail) use ($user) {
                        if (!Hash::check($value, $user->password)) {
                            $fail('The current password field is incorrect.');
                        }
                    }];
                    $rules['password'] = 'required|string|min:6|confirmed';
                }
            }

            $validated = $request->validate($rules, $customMessages);

            $updateData = [
                'name' => $validated['name'],
                'email' => $user->email,
                'mobile' => $validated['mobile'],
                'company_name' => $validated['company_name'] ?? null,
                'state_id' => $validated['state_id'],
                'district_id' => $validated['district_id'],
                'city' => $validated['city'] ?? null,
            ];

            if (!empty($request->password)) {
                $updateData['password'] = Hash::make($request->password);
            }

            PropertyRegistration::updateOrCreate(
                ['auth_id' => $user->id],
                $updateData
            );

            $userPayload = ['name' => $validated['name']];
            if (!empty($request->password)) {
                $userPayload['password'] = Hash::make($request->password);
            }
            $user->update($userPayload);
        }
        // 2. Hotel Asset Role Profile Update
        elseif ($isAssetRole) {
            $rules = [
                'name' => 'required|string|max:150',
                'mobile' => 'required|string|max:20',
                'company_name' => 'nullable|string|max:200',
                'state_id' => 'required|exists:states,id',
                'district_id' => 'required|exists:districts,id',
                'city' => 'nullable|string|max:150',
            ];

            if (!$hasPassword) {
                $rules['password'] = 'required|string|min:6|confirmed';
            } else {
                if ($request->filled('password') || $request->filled('current_password')) {
                    $rules['current_password'] = ['required', 'string', function ($attribute, $value, $fail) use ($user) {
                        if (!Hash::check($value, $user->password)) {
                            $fail('The current password field is incorrect.');
                        }
                    }];
                    $rules['password'] = 'required|string|min:6|confirmed';
                }
            }

            $validated = $request->validate($rules, $customMessages);

            $updateData = [
                'name' => $validated['name'],
                'email' => $user->email,
                'mobile' => $validated['mobile'],
                'company_name' => $validated['company_name'] ?? null,
                'state_id' => $validated['state_id'],
                'district_id' => $validated['district_id'],
                'city' => $validated['city'] ?? null,
            ];

            if (!empty($request->password)) {
                $updateData['password'] = Hash::make($request->password);
            }

            AssetRegistration::updateOrCreate(
                ['auth_id' => $user->id],
                $updateData
            );

            $userPayload = ['name' => $validated['name']];
            if (!empty($request->password)) {
                $userPayload['password'] = Hash::make($request->password);
            }
            $user->update($userPayload);
        }
        // 3. Job Recruiter Role Profile Update
        elseif ($isRecruiterRole) {
            $rules = [
                'name' => 'required|string|max:150',
                'mobile' => 'required|string|max:20',
                'company_name' => 'nullable|string|max:200',
                'state_id' => 'required|exists:states,id',
                'district_id' => 'required|exists:districts,id',
                'city' => 'nullable|string|max:150',
            ];

            if (!$hasPassword) {
                $rules['password'] = 'required|string|min:6|confirmed';
            } else {
                if ($request->filled('password') || $request->filled('current_password')) {
                    $rules['current_password'] = ['required', 'string', function ($attribute, $value, $fail) use ($user) {
                        if (!Hash::check($value, $user->password)) {
                            $fail('The current password field is incorrect.');
                        }
                    }];
                    $rules['password'] = 'required|string|min:6|confirmed';
                }
            }

            $validated = $request->validate($rules, $customMessages);

            $nameParts = explode(' ', trim($validated['name']), 2);
            $firstName = $nameParts[0] ?? $validated['name'];
            $lastName = $nameParts[1] ?? '';

            $updateData = [
                'first_name' => $firstName,
                'last_name' => $lastName,
                'email' => $user->email,
                'mobile' => $validated['mobile'],
                'company_name' => $validated['company_name'] ?? null,
                'state_id' => $validated['state_id'],
                'district_id' => $validated['district_id'],
                'city' => $validated['city'] ?? null,
            ];

            if (!empty($request->password)) {
                $updateData['password'] = Hash::make($request->password);
            }

            JobRecruiter::updateOrCreate(
                ['auth_id' => $user->id],
                $updateData
            );

            $userPayload = ['name' => $validated['name']];
            if (!empty($request->password)) {
                $userPayload['password'] = Hash::make($request->password);
            }
            $user->update($userPayload);
        }
        // 4. Vendor Role Profile Update
        elseif ($isVendorRole) {
            $rules = [
                'vendor_name' => 'required|string|max:200',
                'contact_person' => 'nullable|string|max:150',
                'mobile_number' => 'required|string|max:20',
                'vendor_category_id' => 'nullable|exists:vendor_categories,id',
                'state_id' => 'required|exists:states,id',
                'district_id' => 'required|exists:districts,id',
                'city' => 'nullable|string|max:150',
                'address' => 'nullable|string|max:500',
                'services_offered' => 'nullable|string|max:2000',
            ];

            if (!$hasPassword) {
                $rules['password'] = 'required|string|min:6|confirmed';
            } else {
                if ($request->filled('password') || $request->filled('current_password')) {
                    $rules['current_password'] = ['required', 'string', function ($attribute, $value, $fail) use ($user) {
                        if (!Hash::check($value, $user->password)) {
                            $fail('The current password field is incorrect.');
                        }
                    }];
                    $rules['password'] = 'required|string|min:6|confirmed';
                }
            }

            $validated = $request->validate($rules, $customMessages);

            $updateData = [
                'vendor_name' => $validated['vendor_name'],
                'contact_person' => $validated['contact_person'] ?? null,
                'email' => $user->email,
                'mobile_number' => $validated['mobile_number'],
                'vendor_category_id' => $validated['vendor_category_id'] ?? null,
                'state_id' => $validated['state_id'],
                'district_id' => $validated['district_id'],
                'city' => $validated['city'] ?? null,
                'address' => $validated['address'] ?? null,
                'services_offered' => $validated['services_offered'] ?? null,
            ];

            if (!empty($request->password)) {
                $updateData['password'] = Hash::make($request->password);
            }

            UserVendorDetail::updateOrCreate(
                ['auth_id' => $user->id],
                $updateData
            );

            $userPayload = ['name' => $validated['vendor_name']];
            if (!empty($request->password)) {
                $userPayload['password'] = Hash::make($request->password);
            }
            $user->update($userPayload);
        }
        // 5. Super Admin / Default Profile Update
        else {
            $rules = [
                'name' => 'required|string|max:150',
            ];

            if (!$hasPassword) {
                $rules['password'] = 'required|string|min:6|confirmed';
            } else {
                if ($request->filled('password') || $request->filled('current_password')) {
                    $rules['current_password'] = ['required', 'string', function ($attribute, $value, $fail) use ($user) {
                        if (!Hash::check($value, $user->password)) {
                            $fail('The current password field is incorrect.');
                        }
                    }];
                    $rules['password'] = 'required|string|min:6|confirmed';
                }
            }

            $validated = $request->validate($rules, $customMessages);

            $userPayload = ['name' => $validated['name']];
            if (!empty($request->password)) {
                $userPayload['password'] = Hash::make($request->password);
            }
            $user->update($userPayload);
        }

        return back()->with('success', 'Profile updated successfully.');
    }

    public function getDistricts(Request $request)
    {
        $districts = District::where('state_id', $request->state_id)
            ->orderBy('name')
            ->get(['id', 'name']);

        return response()->json($districts);
    }
}
