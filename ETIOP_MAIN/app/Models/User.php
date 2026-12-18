<?php 
namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'referral_code',
        'is_admin',
        'name',
        'last_name',
        'mobile_number',
        'gender',
        'date_of_joining',
        'dob',
        'addhar',
        'password_word',
        'owner_id',
        'role_id',
        'email',
        'password',
        'status',
        'address', // Optional if needed
        'avatar',  // Optional if needed
        'state',
        'district',
        'category_id',
        'reset_token',
        'reset_token_expiry', 'referral_code','city'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
//     public function walletTransactions()
// {
//     return $this->hasMany(WalletTransaction::class);
// }

public function subscriptions()
    {
        return $this->hasMany(SubscriptionDetail::class, 'user_id');
    }

    // Latest subscription
    public function latestSubscription()
    {
        return $this->hasOne(SubscriptionDetail::class, 'user_id')
                    ->latestOfMany();
    }

    // Active subscription only
    public function activeSubscription()
    {
        return $this->hasOne(SubscriptionDetail::class, 'user_id')
                    ->where('status', 'active');
    }

    /*
    |--------------------------------------------------------------------------
    | PAYMENT RELATION
    |--------------------------------------------------------------------------
    */

    // All payments
    public function payments()
    {
        return $this->hasMany(PaymentDetail::class, 'user_id');
    }

    // Latest payment
    public function latestPayment()
    {
        return $this->hasOne(PaymentDetail::class, 'user_id')
                    ->latestOfMany();
    }
    
public function wallet()
{
    return $this->hasOne(UserWallet::class, 'user_id');
}

public function walletTransactions()
{
    return $this->hasMany(UserWalletTransaction::class, 'user_id');
}

}
