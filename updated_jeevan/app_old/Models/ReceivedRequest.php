<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReceivedRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'loan_bank',
        'request_by',
        'request_to',
        'request_date',
        'request_time',
        'supply_date',
        'bag_stock',
        'tti_status',
        'nat_status',
        'request_details',
    ];

    public function components()
    {
        return $this->hasMany(ReceivedRequestComponent::class);
    }
}
