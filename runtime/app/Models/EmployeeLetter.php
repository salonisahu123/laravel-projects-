<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeLetter extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'business_id',
        'employee_id',
        'letter_template_id',
        'description',
        'generated_file',
        'generated_html',
        'status',
        'issued_date',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function template()
    {
        return $this->belongsTo(LetterTemplate::class, 'letter_template_id');
    }
}
