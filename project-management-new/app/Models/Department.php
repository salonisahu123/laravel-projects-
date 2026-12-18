<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
     protected $fillable = [
        'auth_id',
        'company_id',
        'dept_name',
        'dept_code',
          ];
}
