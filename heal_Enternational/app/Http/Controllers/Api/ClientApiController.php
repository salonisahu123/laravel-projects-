<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use App\Models\Company;
use App\Models\Project;
use App\Models\ProjectQuery;
use App\Models\FormData;
use App\Models\AuditLog;
use App\Models\Notification;
use App\Models\NotificationPreference;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class ClientApiController extends Controller
{
    // 1. STORE CLIENT
    public function store(Request $request)
    {
        $request->validate([
            'name'          => 'required',
            'mobile'        => 'required|unique:users,mobile',
            'password'      => 'required|min:6',
            'company_name'  => 'required',
            'cin'           => 'nullable',
            'gstin'         => 'nullable',
            'address'       => 'nullable',
            'district'      => 'nullable',
            'state'         => 'nullable',
            'industry_type' => 'nullable',
        ]);

        DB::beginTransaction();

        try {

            $role = Role::where('slug', 'client')->first();

            if (!$role) {
                return response()->json([
                    'success' => false,
                    'message' => 'Client role not found'
                ], 404);
            }

            $user = User::create([
                'role_id'       => $role->id,
                'name'          => $request->name,
                'mobile'        => $request->mobile,
                'password_hash' => Hash::make($request->password),
                'is_active'     => true,
            ]);

            $company = Company::create([
                'client_user_id' => $user->id,
                'name'           => $request->company_name,
                'cin'            => $request->cin,
                'gstin'          => $request->gstin,
                'address'        => $request->address,
                'district'       => $request->district,
                'state'          => $request->state,
                'industry_type'  => $request->industry_type,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Client stored successfully',
                'data'    => [
                    'user' => $user,
                    'company' => $company
                ]
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Error',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    // 2. FETCH CLIENTS
    public function index()
    {
        $roleId = Role::where('slug', 'client')->value('id');

        $clients = User::where('role_id', $roleId)
            ->with('company')
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $clients
        ]);
    }

    // 3. SHOW CLIENT
    public function show($id)
    {
        $roleId = Role::where('slug', 'client')->value('id');

        $client = User::with('company')
            ->where('role_id', $roleId)
            ->where('id', $id)
            ->first();

        if (!$client) {
            return response()->json([
                'success' => false,
                'message' => 'Client not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $client
        ]);
    }

public function me(Request $request)
{
    $user = JWTAuth::setToken($request->bearerToken())
        ->authenticate();

    return response()->json([
        'status' => true,
        'message' => 'Profile fetched successfully',
        'data' => $user->load('role', 'company')
    ]);
}

public function updateMe(Request $request)
{
    $user = auth('api')->user();

    $validator = Validator::make($request->all(), [
        'name' => 'required|string|max:255',

        'email' => [
            'nullable',
            'email',
            Rule::unique('users', 'email')->ignore($user->id),
        ],

        'company_name'  => 'nullable|string|max:255',
        'cin'           => 'nullable|string|max:255',
        'gstin'         => 'nullable|string|max:255',
        'address'       => 'nullable|string',
        'district'      => 'nullable|string|max:255',
        'state'         => 'nullable|string|max:255',
        'industry_type' => 'nullable|string|max:255',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'errors' => $validator->errors()
        ], 422);
    }

    // Update User
    $user->update([
        'name'  => $request->name,
        'email' => $request->email,
    ]);

    // Create or Update Company
    $company = Company::updateOrCreate(
        [
            'client_user_id' => $user->id
        ],
        [
            'name'          => $request->company_name,
            'cin'           => $request->cin,
            'gstin'         => $request->gstin,
            'address'       => $request->address,
            'district'      => $request->district,
            'state'         => $request->state,
            'industry_type' => $request->industry_type,
        ]
    );

    return response()->json([
        'status'  => true,
        'message' => 'Profile updated successfully',
        'data'    => [
            'user'    => $user->fresh(),
            'company' => $company,
        ]
    ]);
}

public function submitQueryResponse(Request $request, $queryId)
{
    $user = auth('api')->user();

    $request->validate([
        'client_response_text' => 'required|string',
        'client_response_attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:5120',
    ]);

    $query = ProjectQuery::findOrFail($queryId);

    $project = Project::where('id', $query->project_id)
        ->where('client_id', $user->id)
        ->first();

    if (!$project) {
        return response()->json([
            'status' => false,
            'message' => 'You are not authorized to respond to this query.'
        ], 403);
    }

    if (\App\Helpers\ProjectLockHelper::isLocked($project)) {
    return response()->json([
        'status' => false,
        'message' => \App\Helpers\ProjectLockHelper::message($project),
    ], 422);
    }

    if (in_array($query->status, ['submitted', 'closed'])) {
        return response()->json([
            'status' => false,
            'message' => 'This query response has already been submitted to the portal.'
        ], 422);
    }

    $attachment = $query->client_response_attachment;

    if ($request->hasFile('client_response_attachment')) {

        $file = $request->file('client_response_attachment');

        $fileName = time() . '_' . preg_replace(
            '/\s+/',
            '_',
            $file->getClientOriginalName()
        );

        $uploadPath = public_path('admin/uploads/client-query-responses');

        if (!file_exists($uploadPath)) {
            mkdir($uploadPath, 0775, true);
        }

        $file->move($uploadPath, $fileName);

        $attachment = 'admin/uploads/client-query-responses/' . $fileName;
    }

    $query->update([
        'client_response_text' => $request->client_response_text,
        'client_response_attachment' => $attachment,
        'client_responded_by' => $user->id,
        'client_responded_at' => now(),
        'status' => 'client_response_received',
    ]);

    AuditLog::create([
        'user_id' => $user->id,
        'project_id' => $project->id,
        'action' => 'client_query_response_submitted',
        'entity_type' => 'project_query',
        'entity_id' => $query->id,
        'old_value' => null,
        'new_value' => [
            'status' => $query->status,
            'client_response_text' => $query->client_response_text,
            'client_response_attachment' => $query->client_response_attachment,
        ],
        'ip_address' => request()->ip(),
        'user_agent' => request()->userAgent(),
    ]);

    $staffIds = $project->assigned_staff_ids ?? [];

    if (is_string($staffIds)) {
        $staffIds = json_decode($staffIds, true) ?? [];
    }

    foreach ($staffIds as $staffId) {
        Notification::create([
            'user_id' => $staffId,
            'project_id' => $project->id,
            'type' => 'client_query_response_received',
            'title' => 'Client Response Received',
            'body' => 'Client has submitted a response for query: ' . $query->query_title,
            'is_read' => 0,
            'sent_via_sms' => 0,
            'sent_via_email' => 0,
        ]);
    }

    return response()->json([
        'status' => true,
        'message' => 'Response submitted successfully. Our team will review it before portal submission.',
        'data' => $query->fresh(),
    ]);
}

public function myQueries(Request $request)
{
    $user = auth('api')->user();

    $projectIds = Project::where('client_id', $user->id)
        ->pluck('id');

    $queries = ProjectQuery::whereIn('project_id', $projectIds)
        ->select(
            'id',
            'project_id',
            'query_title',
            'query_text',
            'query_attachment',
            'client_response_text',
            'client_response_attachment',
            'client_responded_at',
            'status',
            'raised_at',
            'responded_at'
        )
        ->latest('raised_at')
        ->get();

    return response()->json([
        'status' => true,
        'message' => 'Queries fetched successfully.',
        'data' => $queries,
    ]);
}

////////////////// Activity ////////////////////////
public function activity(Request $request)
{
    $user = auth('api')->user();

    $activities = Notification::where('user_id', $user->id)
        ->with('project:id,project_name')
        ->latest()
        ->limit(20)
        ->get()
        ->map(function ($notification) {
            return [
                'id' => $notification->id,
                'project_id' => $notification->project_id,
                'project_name' => optional($notification->project)->project_name,
                'type' => $notification->type,
                'title' => $notification->title,
                'body' => $notification->body,
                'is_read' => (bool) $notification->is_read,
                'created_at' => $notification->created_at,
            ];
        });

    return response()->json([
        'status' => true,
        'message' => 'Recent activity fetched successfully.',
        'data' => $activities,
    ]);
}

// FORM DATA
public function myForms(Request $request)
{
    $user = auth('api')->user();

    $projectIds = Project::where('client_id', $user->id)
        ->pluck('id');

    $forms = FormData::whereIn('project_id', $projectIds)
        ->with('project:id,project_name,project_type')
        ->latest('generated_at')
        ->get()
        ->map(function ($form) {
            return [
                'id' => $form->id,
                'project_id' => $form->project_id,
                'project_name' => optional($form->project)->project_name,
                'project_type' => optional($form->project)->project_type,
                'form_type' => $form->form_type,
                'generated_at' => $form->generated_at,
                'version' => $form->version,
                'is_download_available' => !empty($form->generated_file_url),
            ];
        });

    return response()->json([
        'status' => true,
        'message' => 'Forms fetched successfully.',
        'data' => $forms,
    ]);
}

// NOTIFICATION PREFERENCE
public function getNotificationPreferences(Request $request)
{
    $user = auth('api')->user();

    $preferences = NotificationPreference::firstOrCreate(
        ['user_id' => $user->id],
        [
            'sms_enabled' => true,
            'email_enabled' => true,
            'in_app_enabled' => true,
        ]
    );

    return response()->json([
        'status' => true,
        'message' => 'Notification preferences fetched successfully.',
        'data' => $preferences,
    ]);
}

public function updateNotificationPreferences(Request $request)
{
    $user = auth('api')->user();

    $request->validate([
        'sms_enabled' => 'required|boolean',
        'email_enabled' => 'required|boolean',
        'in_app_enabled' => 'required|boolean',
    ]);

    $preferences = NotificationPreference::updateOrCreate(
        ['user_id' => $user->id],
        [
            'sms_enabled' => $request->sms_enabled,
            'email_enabled' => $request->email_enabled,
            'in_app_enabled' => $request->in_app_enabled,
        ]
    );

    return response()->json([
        'status' => true,
        'message' => 'Notification preferences updated successfully.',
        'data' => $preferences,
    ]);
}

// CHANGE PASSWORD
public function changePassword(Request $request)
{
    $user = auth('api')->user();

    $request->validate([
        'current_password' => 'required|string',
        'new_password' => 'required|string|min:6|confirmed',
    ]);

    if (!Hash::check($request->current_password, $user->password_hash)) {
        return response()->json([
            'status' => false,
            'message' => 'Current password is incorrect.'
        ], 422);
    }

    $user->update([
        'password_hash' => Hash::make($request->new_password),
    ]);

    return response()->json([
        'status' => true,
        'message' => 'Password changed successfully.'
    ]);
}

// DOWNLOAD FORM
public function downloadForm(Request $request, $formId)
{
    $user = auth('api')->user();

    $projectIds = Project::where('client_id', $user->id)
        ->pluck('id');

    $form = FormData::where('id', $formId)
        ->whereIn('project_id', $projectIds)
        ->first();

    if (!$form) {
        return response()->json([
            'status' => false,
            'message' => 'Form not found or you are not authorized to access this form.'
        ], 404);
    }

    if (empty($form->generated_file_url)) {
        return response()->json([
            'status' => false,
            'message' => 'Generated file is not available for download yet.'
        ], 422);
    }

    $filePath = public_path($form->generated_file_url);

    if (!file_exists($filePath)) {
        return response()->json([
            'status' => false,
            'message' => 'Generated file was not found on the server.'
        ], 404);
    }

    return response()->download(
        $filePath,
        basename($form->generated_file_url),
        [
            'Content-Type' => 'application/pdf'
        ]
    );
}

/// FCM Update Token
public function updateFcmToken(Request $request)
{
    $request->validate([
        'fcm_token' => 'required|string',
    ]);

    $user = auth('api')->user();

    $user->update([
        'fcm_token' => $request->fcm_token,
    ]);

    return response()->json([
        'status' => true,
        'message' => 'FCM token updated successfully',
    ]);
}

}