<?php

namespace App\Models;

use App\Traits\BelongsToBusiness;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HrAlert extends Model
{
    use HasFactory, BelongsToBusiness;

    protected $table = 'hr_alerts';

    protected $fillable = [
        'business_id',
        'name',
        'attendance_condition',
        'days_count',
        'letter_template_id',
        'frequency',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'days_count' => 'integer',
    ];

    public function letterTemplate()
    {
        return $this->belongsTo(LetterTemplate::class, 'letter_template_id');
    }

    public function getFormattedDescriptionAttribute()
    {
        if (!empty($this->description)) {
            return $this->description;
        }

        $templateTitle = $this->letterTemplate ? $this->letterTemplate->title : 'Letter Template';
        return "If attendance {$this->attendance_condition} is more than {$this->days_count} day(s), send {$templateTitle}, check every {$this->frequency}";
    }
}
