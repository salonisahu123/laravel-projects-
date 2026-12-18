<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = [
        'user_id', 'location_id', 'department_id', 'role_id', 'employee_code',
        'name', 'email', 'phone', 'staff_type', 'designation', 'qualification',
        'specialization', 'pci_faculty_id', 'experience_years', 'publications',
        'patents', 'bio', 'gender', 'joining_date', 'photo', 'is_active',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }
}
