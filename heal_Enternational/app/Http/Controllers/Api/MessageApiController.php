<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Message;
use App\Models\Project;
use Illuminate\Support\Facades\Validator;

class MessageApiController extends Controller
{
    public function messages()
    {
        try {

            $client = auth()->user();

            $project = Project::whereHas('company', function ($q) use ($client) {
                $q->where('client_user_id', $client->id);
            })->latest()->first();

            if (!$project) {
                return response()->json([
                    'status' => false,
                    'message' => 'Project not found'
                ], 404);
            }
            

            $messages = Message::where('project_id', $project->id)
                ->orderBy('id')
                ->get();

            return response()->json([
                'status' => true,
                'message' => 'Messages fetched successfully',
                'data' => $messages
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function sendMessage(Request $request)
    {
        try {

            $validator = Validator::make($request->all(), [
                'message' => 'required_without:attachment',
                'attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:25600'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validator->errors()->first()
                ], 422);
            }

            $client = auth()->user();

            $project = Project::whereHas('company', function ($q) use ($client) {
                $q->where('client_user_id', $client->id);
            })->latest()->first();

            if (!$project) {
                return response()->json([
                    'status' => false,
                    'message' => 'Project not found'
                ], 404);
            }

            if (\App\Helpers\ProjectLockHelper::isLocked($project)) {
            return response()->json([
                'status' => false,
                'message' => \App\Helpers\ProjectLockHelper::message($project),
            ], 422);
        }

            $message = new Message();

            $message->project_id = $project->id;
            $message->sender_user_id = $client->id;
            $message->message_text = $request->message;
            $message->message_type = 'user';

            $message->is_read_by_client = 1;
            $message->is_read_by_staff = 0;

            if ($request->hasFile('attachment')) {

                $file = $request->file('attachment');

                $filename = time().'_'.$file->getClientOriginalName();

                $file->move(
                    public_path('admin/uploads/messages'),
                    $filename
                );

                $message->attachment_url =
                    'admin/uploads/messages/'.$filename;

                $message->attachment_name =
                    $file->getClientOriginalName();
            }

            $message->save();

            return response()->json([
                'status' => true,
                'message' => 'Message sent successfully',
                'data' => $message
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
    
    //////////////// Mark MSG READ /////////////////////
    public function markClientMessageRead($messageId)
{
    try {
        $client = auth()->user();

        $project = Project::whereHas('company', function ($q) use ($client) {
            $q->where('client_user_id', $client->id);
        })->latest()->first();

        if (!$project) {
            return response()->json([
                'status' => false,
                'message' => 'Project not found'
            ], 404);
        }

        $message = Message::where('id', $messageId)
            ->where('project_id', $project->id)
            ->whereNull('sender_user_id')
            ->orWhere(function ($query) use ($messageId, $project, $client) {
                $query->where('id', $messageId)
                    ->where('project_id', $project->id)
                    ->where('sender_user_id', '!=', $client->id);
            })
            ->first();

        if (!$message) {
            return response()->json([
                'status' => false,
                'message' => 'Message not found or cannot be marked as read'
            ], 404);
        }

        $message->update([
            'is_read_by_client' => 1,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Message marked as read successfully',
            'data' => [
                'id' => $message->id,
                'is_read_by_client' => true,
            ]
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}
}