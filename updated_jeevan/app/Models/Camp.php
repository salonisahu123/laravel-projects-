<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Camp extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'blood_bank_name',
        'organiser_id',
        'organiser_name',
        'organiser_type',
        'organiser_address',
        'organiser_mobile',
        'organiser_email',
        'camp_date',
        'start_time',
        'end_time',
        'camp_name',
        'camp_type',
        'expected_donor',
        'state',
        // 'district',
        'unit_collected',
        'city',
        'pincode',
        'camp_address',
        'material_qty',
        'special_instructions',
    ];

    public function organiser()
    {
        return $this->belongsTo(Organiser::class, 'organiser_id');
    }
    public function donors()
{
    return $this->hasMany(Donor::class, 'camp_id');
}
public function excelImports()
{
    return $this->hasMany(CampExcelImport::class, 'camp_id');
}
}
