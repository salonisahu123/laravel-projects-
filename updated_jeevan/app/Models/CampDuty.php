<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CampDuty extends Model
{
    use HasFactory;

    protected $fillable = ['camp_name','organiser_name','user_id','blood_bank_name','camp_id'];

    public function persons()
    {
        return $this->hasMany(CampDutyPerson::class);
    }

    public function camp()
    {
        return $this->belongsTo(Camp::class, 'camp_id');
    }
}
