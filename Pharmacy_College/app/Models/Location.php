<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    protected $fillable = ['user_id', 'name', 'code', 'location_type', 'capacity', 'status'];

    public function departments()
    {
        return $this->hasMany(Department::class);
    }
}
