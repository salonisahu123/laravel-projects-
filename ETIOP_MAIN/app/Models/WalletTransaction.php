<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WalletTransaction extends Model
{
    use HasFactory;

    protected $table = 'wallet_transactions';

    protected $fillable = [
        'user_id',
        'type',          // credit | debit
        'amount',
        'source',        // package_purchase, referral_bonus, wallet_used, coins_used
        'reference_id',  // order_id / transaction_id
    ];

    /**
     * Relation: Transaction belongs to User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
