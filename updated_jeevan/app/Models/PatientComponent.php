<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PatientComponent extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'component',
        'quantity',
        'volume',
        'testing',
        'component_price',
        'testing_price','p_component_status'
    ];

    public function statusHistory()
{
    return $this->hasMany(
        PatientComponentStatusHistory::class,
        'patient_component_id'
    );
}
public function statusHistories()
{
    return $this->hasMany(
        PatientComponentStatusHistory::class,
        'patient_component_id'
    );
}
}
