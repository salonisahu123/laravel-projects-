<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PgnLibrary extends Model
{
    protected $fillable = [
        'level',
        'zip_file',
        'folder_path'
    ];
}
