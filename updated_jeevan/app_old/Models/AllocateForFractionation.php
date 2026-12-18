<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AllocateForFractionation extends Model
{
    protected $fillable = ['outward_for','bag_count','date_time','blood_bank_name','user_id'];

public function bags()
{
    return $this->hasMany(AllocateForFractionationBag::class, 'loan_outward_id');
}
    
}