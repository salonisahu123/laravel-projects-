<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeCodeSetting extends Model
{
    use HasFactory;

    protected $table = 'employee_code_settings';

    protected $fillable = [
        'business_id',
        'auto_generate',
        'prefix',
        'length',
        'suffix',
        'next_number',
    ];

    protected $casts = [
        'auto_generate' => 'boolean',
        'length' => 'integer',
        'next_number' => 'integer',
    ];

    public function business()
    {
        return $this->belongsTo(Business::class);
    }

    public function generatePreviewCode(int $number = 1): string
    {
        $prefix = $this->prefix ?? '';
        $suffix = $this->suffix ?? '';
        $padded = str_pad((string)$number, max(1, $this->length ?? 3), '0', STR_PAD_LEFT);
        return $prefix . $padded . $suffix;
    }
}
