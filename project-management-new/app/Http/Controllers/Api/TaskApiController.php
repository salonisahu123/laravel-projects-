<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;

class TaskApiController extends Controller
{
    /**
     * Store a newly created task (API).
     */
    public function store(Request $request)
{
    
    $validator = Validator::make($request->all(), [
    'title' => 'required|string|max:255',
    'related_to' => 'required|in:project,lead,other',
    'project_id' => 'nullable',
    'assign_to' => 'required|exists:users,id',
    'collaborator' => 'required|array',
    'status' => 'required|string',
    'label_id' => 'required|exists:labels,id',
    'from_date' => 'required|date',
    'to_date' => 'required|date',
    'description' => 'required|string',
    'file' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx,xlsx,xls,json|max:2048',
]);

$validator->after(function ($validator) use ($request) {
    $relatedTo = $request->related_to;
    $projectId = $request->project_id;

    if ($relatedTo === 'project') {
        if (!$projectId || !\DB::table('projects')->where('id', $projectId)->exists()) {
            $validator->errors()->add('project_id', 'The selected project does not exist.');
        }
    }

    if ($relatedTo === 'lead') {
        if (!$projectId || !\DB::table('leads')->where('id', $projectId)->exists()) {
            $validator->errors()->add('project_id', 'The selected lead does not exist.');
        }
    }

    if ($relatedTo === 'other' && $projectId !== null) {
        $validator->errors()->add('project_id', 'No project ID should be provided when related to other.');
    }
});

if ($validator->fails()) {
    return response()->json([
        'success' => false,
        'message' => 'Validation failed',
        'errors' => $validator->errors(),
    ], 422);
}


    try {
        $task = new Task();
        $task->auth_id = $request->user_id;
        $task->title = $request->title;
        $task->related_to = $request->related_to;
        $task->project_id = in_array($request->related_to, ['project', 'lead']) ? $request->project_id : null;

        $task->assign_to = $request->assign_to;
        $task->collaborator = json_encode($request->collaborator);
        $task->status = $request->status;
        $task->label_id = $request->label_id;
        $task->from_date = $request->from_date;
        $task->to_date = $request->to_date;
        $task->description = $request->description;

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $destinationPath = public_path('uploads/tasks');

            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true);
            }

            $file->move($destinationPath, $filename);
            $task->file = 'uploads/tasks/' . $filename;
        }

        $task->save();

        Activity::create([
            'auth_id' => $request->user_id,
            'owner_id' => $request->user_id,
            'table_name' => 'tasks',
            'table_id' => $task->id,
            'operation' => 'create',
            'description' => 'Task Added: ' . $task->title,
        ]);
          Activity::create([
            'auth_id' => $request->user_id,
            'owner_id' => $request->user_id,
            'table_name' => 'lead_converteds',
            'table_id' => $task->id,
            'operation' => 'create',
            'description' => 'Task Added: ' . $task->title,
        ]);
        

        $task = Task::where('id', $task->id)->with(['project', 'assignee', 'author', 'label'])->first();

        return response()->json([
            'success' => true,
            'message' => 'Task created successfully.',
            'data' => $task
        ], 201);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Something went wrong while creating the task.',
            'error' => $e->getMessage()
        ], 500);
    }
}

public function fetchTasks(Request $request)
{
   

    $tasks = Task::with(['project', 'assignee', 'author', 'label'])
        ->where('assign_to', $request->assign_to)
        ->where('related_to', 'lead')
        ->where('project_id', $request->lead_id)
        ->latest()
        ->get();

    return response()->json([
        'success' => true,
        'data' => $tasks
    ]);
}

}
