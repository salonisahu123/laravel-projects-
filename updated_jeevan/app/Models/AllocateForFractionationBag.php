<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AllocateForFractionationBag extends Model
{
    protected $fillable = ['loan_outward_id','bag_id','component'];

 public function outward()
{
    return $this->belongsTo(AllocateForFractionation::class, 'loan_outward_id');
}
}
