<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectCompletionReport extends Model
{
    protected $fillable = [
        'project_id',
        'generated_by',
        'report_no',
        'remarks',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function generatedBy()
    {
        return $this->belongsTo(User::class, 'generated_by');
    }
}