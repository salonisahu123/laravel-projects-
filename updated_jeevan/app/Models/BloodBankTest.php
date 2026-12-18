<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BloodBankTest extends Model
{
    use HasFactory;

    protected $table = 'blood_bank_tests';

     protected $fillable = [
        'method',
        'blood_group',
        'anti_a',
        'anti_b',
        'anti_ab',
        'anti_d1',
        'anti_a1',
        'anti_h',
        'igg_m1',
        'igg_m2',
        'igg_m',
        'a_cell',
        'b_cell',
        'o_cell',
        'date',
        'time',
        'remark',
        'validated_by',
        'validation_date',
        'validation_time',
        'bag_id',
        'cross_method',
        'cross_component',
        'cross_major_rt',
        'cross_minor_rt',
        'cross_compatibility',
        'bag_issue_patient',
        'bag_issue_number',
        'bag_issue_visual',

        // NEW FIELDS FOR STEPS 1–6
        'patient_id',
        'allocated_by',
        'cross_validated_by',
        'cross_validation_date',
        'cross_validation_time',
        'issued_by','status',
    ];
}
