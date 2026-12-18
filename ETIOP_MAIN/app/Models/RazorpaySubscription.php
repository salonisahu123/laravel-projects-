<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RazorpaySubscription extends Model
{
    protected $fillable = [
        'user_id',
        'subscription_detail_id',
        'razorpay_subscription_id',
        'razorpay_plan_id',
        'plan_name',
        'status',
        'current_cycle',
        'total_cycles',
        'started_at',
        'next_charge_at',
        'cancelled_at'
    ];
}