<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FormData extends Model
{
    protected $table = 'form_data';

    protected $fillable = [
        'project_id',
        'form_type',
        'form_data',
        'generated_file_url',
        'generated_at',
        'generated_by_user_id',
        'version',
    ];
    
    public function project()
{
    return $this->belongsTo(Project::class, 'project_id');
}
}