<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CampDutyPerson extends Model
{
    use HasFactory;
    protected $table = 'camp_duty_persons';


protected $fillable = [
    'camp_duty_id',
    'first_name',
    'middle_name',
    'last_name',
    'mobile'
];

    public function campDuty()
    {
        return $this->belongsTo(CampDuty::class);
    }
}
