<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LabItem extends Model
{
    protected $fillable = [
        'location_id', 'department_id', 'item_code', 'barcode', 'name',
        'category', 'quantity', 'unit', 'min_stock_alert', 'expiry_date',
        'condition_status',
    ];

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }
}
