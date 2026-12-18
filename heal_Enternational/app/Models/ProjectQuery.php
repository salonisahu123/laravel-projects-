<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectQuery extends Model
{
    protected $table = 'project_queries';

    protected $fillable = [
        'project_id',

        // Authority query
        'query_title',
        'query_text',
        'query_attachment',
        'raised_by',
        'raised_at',

        // Client response
        'client_response_text',
        'client_response_attachment',
        'client_responded_by',
        'client_responded_at',

        // Staff internal review
        'staff_remarks',
        'staff_remarks_by',
        'staff_remarks_at',

        // Final portal response by staff/admin
        'response_text',
        'response_attachment',
        'responded_by',
        'responded_at',

        // Workflow
        'status',
    ];
}