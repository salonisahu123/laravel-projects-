<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'auth_id',
        'table_name',
        'table_id',
        'operation',
        'description',
        'remark',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'auth_id');
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'auth_id');
    }

public function company()
{
    return $this->belongsTo(User::class, 'company_id');
}

}