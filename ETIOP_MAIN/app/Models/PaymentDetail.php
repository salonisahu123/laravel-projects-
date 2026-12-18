<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentDetail extends Model
{
    protected $table = 'payment_details';

  protected $fillable = [

    'user_id',

    'subscription_id',

    'razorpay_order_id',

    'razorpay_payment_id',

    'razorpay_signature',

    'amount',

    'currency',

    'payment_status',

    'payment_type',

    'wallet_used',

    'razorpay_amount',

    'plan_name',

    'plan_duration',

    'plan_duration_type',

    'features'
];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function subscription()
    {
        return $this->belongsTo(SubscriptionDetail::class);
    }
}