<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Task extends Model
{
    protected $fillable = [
        'auth_id','company_id','title','related_to',
        'project_id','source_type','source_id','assign_to','collaborator',
        'status','label_id',
        'from_date','to_date',
        'started_at','paused_at','total_time',
        'reassign_remark','hold_remark','complete_remark',
        'description','file','completed_at'
    ];

   
    protected $casts = [
    'total_time' => 'integer',
    'started_at' => 'datetime',
    'paused_at' => 'datetime',
    'collaborator' => 'array'

];

   public function project()
{
    return $this->belongsTo(Project::class, 'project_id');
}

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assign_to');
    }

    public function auth()
{
    return $this->belongsTo(User::class, 'auth_id');
}

public function company()
{
    return $this->belongsTo(User::class, 'company_id');
}

 public function label()
    {
        return $this->belongsTo(Label::class, 'label_id');
    }


public function getTotalTimeFormattedAttribute()
{
    $seconds = (int) $this->total_time;

    $hours = floor($seconds / 3600);
    $minutes = floor(($seconds % 3600) / 60);

    return $hours . " hrs " . $minutes . " min";
}


}
