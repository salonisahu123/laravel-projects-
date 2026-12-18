<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyModule extends Model
{
    protected $table = 'company_modules';

    protected $fillable = [
        'company_id',
        'projects',
        'tasks',
        'planning',
        'timesheets',
        'testings',
        'performance',
        'leads',
        'clients',
        'quotations',
        'chats',
        'meetings',
        'tickets',
        'employees',
        'departments',
        'teams',
        'roles_permissions',
    ];

    protected $casts = [
        'projects' => 'boolean',
        'tasks' => 'boolean',
        'planning' => 'boolean',
        'timesheets' => 'boolean',
        'testings' => 'boolean',
        'performance' => 'boolean',
        'leads' => 'boolean',
        'clients' => 'boolean',
        'quotations' => 'boolean',
        'chats' => 'boolean',
        'meetings' => 'boolean',
        'tickets' => 'boolean',
        'employees' => 'boolean',
        'departments' => 'boolean',
        'teams' => 'boolean',
        'roles_permissions' => 'boolean',
    ];

    public function company()
    {
        return $this->belongsTo(User::class, 'company_id');
    }
}
