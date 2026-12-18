<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wallet extends Model
{
    use HasFactory;

    /**
     * Table name
     */
    protected $table = 'wallets';

    /**
     * Primary key
     */
    protected $primaryKey = 'id';

    /**
     * Key type
     */
    protected $keyType = 'int'; // bigint handled automatically

    /**
     * Auto increment
     */
    public $incrementing = true;

    /**
     * Timestamps
     */
    public $timestamps = true;

    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';

    /**
     * Mass assignable fields
     */
    protected $fillable = [
        'user_id',
        'upi_id',
        'amount',
    ];

    /**
     * Casts
     */
    protected $casts = [
        'amount' => 'decimal:2',
    ];

    /**
     * Relationship: Wallet belongs to User
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
