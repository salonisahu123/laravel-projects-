<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HotelCategory;
use App\Models\JobCategory;
use App\Models\JobListing;
use App\Models\JobRole;
use App\Models\JobSeeker;
use App\Models\JobSeekerAchievement;
use App\Models\State;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JobSeekerProfileController extends Controller
{
    /**
     * Get authenticated candidate user.
     */
    protected function getAuthUser()
    {
        return Auth::guard('web')->user() ?? Auth::guard('job_seeker')->user();
    }

    /**
     * Display candidate profile dashboard.
     */
    public function index()
    {
        $user = $this->getAuthUser();
        if (!$user) {
            return redirect()->route('login');
        }

        $activeRoles = $user->roles
            ? $user->roles->filter(fn ($r) => $r->status && ($r->pivot->status ?? false))->values()
            : collect();
        $roleSlugs = $activeRoles->pluck('slug')->toArray();

        $isJobSeekerRole = in_array('job-seeker', $roleSlugs)
            || in_array('job_seeker', $roleSlugs)
            || Auth::guard('job_seeker')->check()
            || ($user->registration_type === 'job_seeker' || $user->registration_type === 'job-seeker')
            || ($user->user_slug === 'job_seeker' || $user->user_slug === 'job-seeker');
            
        $isVendorRole = in_array('vendor', $roleSlugs);

        if ($isVendorRole && !$isJobSeekerRole) {
            return redirect()->route('vendors.index');
        }

        if (!$isJobSeekerRole) {
            return redirect()->route('profile.index');
        }

        // Retrieve or create JobSeeker record
        $jobSeeker = JobSeeker::with('achievements')->firstOrCreate(
            ['auth_id' => $user->id],
            [
                'first_name' => $user->name ?? 'Candidate',
                'email' => $user->email,
                'current_designation' => 'Front Office Manager',
                'experience' => '5 - 8 Years',
                'department' => 'Front Office',
                'preferred_location' => 'Goa',
                'notice_period' => '30 days',
                'compensation_expectation' => '₹12 Lakh - ₹18 Lakh',
                'is_confidential' => true,
                'completion_percentage' => 85,
                'personality_tag' => 'System Improver',
                'status' => true,
            ]
        );

        $jobSeeker->completion_percentage = $this->calculateCompletion($jobSeeker);
        $jobSeeker->save();

        // Master lookup tables
        $departments = JobCategory::where('status', true)->orderBy('name')->get();
        $jobRoles = JobRole::where('status', true)->orderBy('name')->get();
        $states = State::where('status', true)->orderBy('name')->get();
        $hotelCategories = HotelCategory::where('status', true)->orderBy('name')->get();

        // Achievements
        $achievements = $jobSeeker->achievements;

        // Matching Opportunities
        $matchingJobs = JobListing::where('status', true)
            ->with(['jobCategory', 'jobRecruiter'])
            ->latest()
            ->take(6)
            ->get();

        return view('admin.my-profile.index', compact(
            'user',
            'jobSeeker',
            'departments',
            'jobRoles',
            'states',
            'hotelCategories',
            'achievements',
            'matchingJobs'
        ));
    }

    /**
     * Display dedicated profile view page for job seeker.
     */
    public function show()
    {
        $user = $this->getAuthUser();
        if (!$user) {
            return redirect()->route('login');
        }

        $activeRoles = $user->roles
            ? $user->roles->filter(fn ($r) => $r->status && ($r->pivot->status ?? false))->values()
            : collect();
        $roleSlugs = $activeRoles->pluck('slug')->toArray();

        $isJobSeekerRole = in_array('job-seeker', $roleSlugs)
            || in_array('job_seeker', $roleSlugs)
            || Auth::guard('job_seeker')->check()
            || ($user->registration_type === 'job_seeker' || $user->registration_type === 'job-seeker')
            || ($user->user_slug === 'job_seeker' || $user->user_slug === 'job-seeker');
            
        $isVendorRole = in_array('vendor', $roleSlugs);

        if ($isVendorRole && !$isJobSeekerRole) {
            return redirect()->route('vendors.index');
        }

        if (!$isJobSeekerRole) {
            return redirect()->route('profile.index');
        }

        $jobSeeker = JobSeeker::with('achievements')->where('auth_id', $user->id)->first();
        if (!$jobSeeker) {
            return redirect()->route('my-profile.index');
        }

        $jobSeeker->completion_percentage = $this->calculateCompletion($jobSeeker);
        $jobSeeker->save();

        $achievements = $jobSeeker->achievements;
        $departments = JobCategory::where('status', true)->orderBy('name')->get();
        $jobRoles = JobRole::where('status', true)->orderBy('name')->get();

        return view('admin.my-profile.show', compact('user', 'jobSeeker', 'achievements', 'departments', 'jobRoles'));
    }

    /**
     * Save 7-step wizard profile data.
     */
    public function saveProfile(Request $request)
    {
        $user = $this->getAuthUser();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'name' => 'required|string|max:150',
            'current_role' => 'nullable|string|max:150',
            'current_city' => 'nullable|string|max:150',
            'department' => 'nullable|string|max:150',
            'preferred_location' => 'nullable|string|max:150',
            'years_experience' => 'nullable|string|max:100',
            'notice_period' => 'nullable|string|max:100',
            'compensation_expectation' => 'nullable|string|max:150',
        ], [
            'name.required' => 'The name field is required.',
            'current_role.required' => 'The current role field is required.',
            'current_city.required' => 'The current city field is required.',
            'department.required' => 'The department field is required.',
            'preferred_location.required' => 'The preferred location field is required.',
            'years_experience.required' => 'The years of experience field is required.',
            'notice_period.required' => 'The notice period field is required.',
            'compensation_expectation.required' => 'The compensation expectation field is required.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Please correct the highlighted fields.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $jobSeeker = JobSeeker::firstOrCreate(['auth_id' => $user->id]);

        // Handle Profile Image Upload
        if ($request->hasFile('profile_image')) {
            $file = $request->file('profile_image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $destinationPath = public_path('admin/uploads/profiles/job-seekers');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }
            $file->move($destinationPath, $filename);
            $jobSeeker->profile_image = 'admin/uploads/profiles/job-seekers/' . $filename;
        }

        // Step 1: Basics
        if ($request->has('name')) {
            $user->update(['name' => $request->name]);
            $jobSeeker->first_name = $request->name;
        }
        if ($request->has('current_role')) {
            $jobSeeker->current_designation = $request->current_role;
        }
        if ($request->has('current_city')) {
            $jobSeeker->current_city = $request->current_city;
        }
        if ($request->has('preferred_location')) {
            $jobSeeker->preferred_location = $request->preferred_location;
        }
        if ($request->has('department')) {
            $jobSeeker->department = $request->department;
        }
        if ($request->has('years_experience')) {
            $jobSeeker->experience = $request->years_experience;
        }
        if ($request->has('notice_period')) {
            $jobSeeker->notice_period = $request->notice_period;
        }
        if ($request->has('compensation_expectation')) {
            $jobSeeker->compensation_expectation = $request->compensation_expectation;
        }
        if ($request->has('is_confidential')) {
            $jobSeeker->is_confidential = (bool) $request->is_confidential;
        }

        // Step 2: Career Scope
        if ($request->has('property_types')) {
            $jobSeeker->property_types = is_array($request->property_types) ? $request->property_types : (json_decode($request->property_types, true) ?? []);
        }
        if ($request->has('management_types')) {
            $jobSeeker->management_types = is_array($request->management_types) ? $request->management_types : (json_decode($request->management_types, true) ?? []);
        }
        if ($request->has('property_sizes')) {
            $jobSeeker->property_sizes = is_array($request->property_sizes) ? $request->property_sizes : (json_decode($request->property_sizes, true) ?? []);
        }
        if ($request->has('career_metrics')) {
            $jobSeeker->career_metrics = is_array($request->career_metrics) ? $request->career_metrics : (json_decode($request->career_metrics, true) ?? []);
        }
        if ($request->has('pre_opening_experience')) {
            $jobSeeker->pre_opening_experience = $request->pre_opening_experience;
        }
        if ($request->has('scope_highlights')) {
            $jobSeeker->scope_highlights = is_array($request->scope_highlights) ? $request->scope_highlights : (json_decode($request->scope_highlights, true) ?? []);
        }

        // Step 3: Systems
        if ($request->has('pms_systems')) {
            $jobSeeker->pms_systems = is_array($request->pms_systems) ? $request->pms_systems : (json_decode($request->pms_systems, true) ?? []);
        }
        if ($request->has('pos_systems')) {
            $jobSeeker->pos_systems = is_array($request->pos_systems) ? $request->pos_systems : (json_decode($request->pos_systems, true) ?? []);
        }
        if ($request->has('channel_managers')) {
            $jobSeeker->channel_managers = is_array($request->channel_managers) ? $request->channel_managers : (json_decode($request->channel_managers, true) ?? []);
        }
        if ($request->has('system_type')) {
            $jobSeeker->system_type = $request->system_type;
        }
        if ($request->has('system_comfort_level')) {
            $jobSeeker->system_comfort_level = $request->system_comfort_level;
        }

        // Step 4: Work Style Sliders (12 values)
        if ($request->has('workstyle_scores')) {
            $jobSeeker->workstyle_scores = is_array($request->workstyle_scores) ? $request->workstyle_scores : (json_decode($request->workstyle_scores, true) ?? []);
        }

        // Step 5: Preferences
        if ($request->has('preferred_culture')) {
            $jobSeeker->preferred_culture = is_array($request->preferred_culture) ? $request->preferred_culture : (json_decode($request->preferred_culture, true) ?? []);
        }
        if ($request->has('preferred_hotel_types')) {
            $jobSeeker->preferred_hotel_types = is_array($request->preferred_hotel_types) ? $request->preferred_hotel_types : (json_decode($request->preferred_hotel_types, true) ?? []);
        }
        if ($request->has('top_career_priorities')) {
            $jobSeeker->top_career_priorities = is_array($request->top_career_priorities) ? $request->top_career_priorities : (json_decode($request->top_career_priorities, true) ?? []);
        }

        // Step 6: Growth
        if ($request->has('growth_role_next')) {
            $jobSeeker->growth_role_next = $request->growth_role_next;
        }
        if ($request->has('growth_property_target')) {
            $jobSeeker->growth_property_target = $request->growth_property_target;
        }
        if ($request->has('what_brings_best')) {
            $jobSeeker->what_brings_best = is_array($request->what_brings_best) ? $request->what_brings_best : (json_decode($request->what_brings_best, true) ?? []);
        }
        if ($request->has('what_drains_you')) {
            $jobSeeker->what_drains_you = is_array($request->what_drains_you) ? $request->what_drains_you : (json_decode($request->what_drains_you, true) ?? []);
        }
        if ($request->has('non_negotiables')) {
            $jobSeeker->non_negotiables = is_array($request->non_negotiables) ? $request->non_negotiables : (json_decode($request->non_negotiables, true) ?? []);
        }
        if ($request->has('notes')) {
            $jobSeeker->notes = $request->notes;
        }

        // Step 7: Privacy
        if ($request->has('visibility_mode')) {
            $jobSeeker->visibility_mode = $request->visibility_mode;
        }
        if ($request->has('privacy_settings')) {
            $jobSeeker->privacy_settings = is_array($request->privacy_settings) ? $request->privacy_settings : (json_decode($request->privacy_settings, true) ?? []);
        }
        if ($request->has('consent_agreed')) {
            $jobSeeker->consent_agreed = (bool) $request->consent_agreed;
        }

        $jobSeeker->completion_percentage = $this->calculateCompletion($jobSeeker);
        $jobSeeker->save();

        return response()->json([
            'success' => true,
            'message' => 'Profile updated successfully!',
            'jobSeeker' => $jobSeeker,
            'completion_percentage' => $jobSeeker->completion_percentage,
        ]);
    }

    /**
     * Helper to compute dynamic profile completion percentage up to 100%.
     */
    protected function calculateCompletion(JobSeeker $jobSeeker): int
    {
        $completion = 0;

        // Step 1: Basics
        if (!empty($jobSeeker->first_name) && !empty($jobSeeker->current_designation)) {
            $completion += 15;
        } elseif (!empty($jobSeeker->first_name)) {
            $completion += 8;
        }

        // Step 2: Career Scope
        if (!empty($jobSeeker->property_types) || !empty($jobSeeker->career_metrics) || !empty($jobSeeker->property_sizes)) {
            $completion += 15;
        }

        // Step 3: Systems
        if (!empty($jobSeeker->system_type) || !empty($jobSeeker->system_comfort_level) || !empty($jobSeeker->pms_systems)) {
            $completion += 15;
        }

        // Step 4: Work Style Sliders
        if (!empty($jobSeeker->workstyle_scores)) {
            $completion += 15;
        }

        // Step 5: Preferences
        if (!empty($jobSeeker->preferred_hotel_types) || !empty($jobSeeker->preferred_culture)) {
            $completion += 15;
        }

        // Step 6: Growth
        if (!empty($jobSeeker->growth_role_next) || !empty($jobSeeker->what_brings_best) || !empty($jobSeeker->growth_property_target)) {
            $completion += 15;
        }

        // Step 7: Privacy & Consent
        if ($jobSeeker->consent_agreed || !empty($jobSeeker->privacy_settings) || !empty($jobSeeker->visibility_mode)) {
            $completion += 10;
        }

        return min(100, max(14, $completion));
    }

    /**
     * Store candidate achievement.
     */
    public function storeAchievement(Request $request)
    {
        $user = $this->getAuthUser();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $jobSeeker = JobSeeker::firstOrCreate(['auth_id' => $user->id]);

        $achievement = $jobSeeker->achievements()->create([
            'title' => $request->title,
            'area' => $request->area ?? $jobSeeker->department,
            'property_type' => $request->property_type ?? 'Mid-Market Hotel',
            'context' => $request->context,
            'action_taken' => $request->action_taken,
            'metric_value' => $request->metric_value,
            'is_measurable' => $request->has('metric_value') && !empty($request->metric_value),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Achievement added successfully!',
            'achievement' => $achievement,
            'total_count' => $jobSeeker->achievements()->count(),
        ]);
    }

    /**
     * Delete candidate achievement.
     */
    public function deleteAchievement($id)
    {
        $user = $this->getAuthUser();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $jobSeeker = JobSeeker::where('auth_id', $user->id)->first();
        if (!$jobSeeker) {
            return response()->json(['success' => false, 'message' => 'Job seeker profile not found'], 404);
        }

        $achievement = $jobSeeker->achievements()->find($id);
        if ($achievement) {
            $achievement->delete();
            return response()->json([
                'success' => true,
                'message' => 'Achievement deleted successfully!',
                'total_count' => $jobSeeker->achievements()->count(),
            ]);
        }

        return response()->json(['success' => false, 'message' => 'Achievement not found'], 404);
    }
}
