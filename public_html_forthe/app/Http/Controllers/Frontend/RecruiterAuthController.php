<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\JobRecruiter;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class RecruiterAuthController extends Controller
{
    public function register()
    {
        return view('frontend.recruiter.register');
    }

    public function storeRegister(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'company_name' => ['required', 'string', 'max:200'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'mobile' => [
                'required',
                'string',
                function ($attribute, $value, $fail) {
                    $digitsOnly = preg_replace('/\D/', '', $value);
                    if (strlen($digitsOnly) < 7) {
                        $fail('Please enter a valid mobile number.');
                    }
                    if (strlen($digitsOnly) > 15) {
                        $fail('Mobile number is too long.');
                    }
                },
            ],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        DB::beginTransaction();

        try {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'status' => 0,
            ]);

            $recruiterRole = Role::where('slug', 'recruiter')->first();

            if ($recruiterRole) {
                $user->roles()->syncWithoutDetaching([
                    $recruiterRole->id => [
                        'status' => 0,
                    ],
                ]);
            }

            $recruiterData = [
                'auth_id' => $user->id,
            ];

            if (Schema::hasColumn('job_recruiters', 'first_name')) {
                $recruiterData['first_name'] = $request->name;
            }

            if (Schema::hasColumn('job_recruiters', 'name')) {
                $recruiterData['name'] = $request->name;
            }

            if (Schema::hasColumn('job_recruiters', 'company_name')) {
                $recruiterData['company_name'] = $request->company_name;
            }

            if (Schema::hasColumn('job_recruiters', 'email')) {
                $recruiterData['email'] = $request->email;
            }

            if (Schema::hasColumn('job_recruiters', 'mobile')) {
                $recruiterData['mobile'] = $request->mobile;
            }

            if (Schema::hasColumn('job_recruiters', 'status')) {
                $recruiterData['status'] = 0;
            }

            JobRecruiter::create($recruiterData);

            DB::commit();

            return redirect()
                ->route('recruiter.register')
                ->with('success', 'Registration submitted successfully. Your account is pending admin approval.');

        } catch (\Exception $e) {
            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', 'Something went wrong. Please try again.');
        }
    }
}