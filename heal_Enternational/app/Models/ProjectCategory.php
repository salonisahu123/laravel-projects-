<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'project_type',
        'category_name',
        'document_name',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

        public function category()
    {
        return $this->belongsTo(ProjectCategory::class, 'project_category_id');
    }
}