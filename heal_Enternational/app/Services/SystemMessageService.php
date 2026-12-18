<?php

namespace App\Services;

use App\Models\Message;

class SystemMessageService
{
    public function create(
        int $projectId,
        string $messageText
    ): Message {
        return Message::create([
            'project_id' => $projectId,
            'sender_user_id' => null,
            'message_text' => $messageText,
            'attachment_url' => null,
            'attachment_name' => null,
            'is_read_by_client' => 0,
            'is_read_by_staff' => 0,
            'message_type' => 'system',
        ]);
    }
}