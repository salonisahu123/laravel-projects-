<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectDeliverableRevision extends Model
{
    protected $table = 'project_deliverable_revisions';

    protected $fillable = [
        'deliverable_id',
        'action_by',
        'action_type',
        'file_path',
        'link_url',
        'remarks',
    ];

    public function deliverable()
    {
        return $this->belongsTo(ProjectDeliverable::class, 'deliverable_id');
    }

    public function actor()
    {
        return $this->belongsTo(User::class, 'action_by');
    }
}
