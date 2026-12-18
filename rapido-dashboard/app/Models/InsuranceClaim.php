<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InsuranceClaim extends Model
{
    use HasFactory;

    protected $table = 'insurance_claims';

    protected $fillable = [
        'claim_code',
        'user_id',
        'parcel_id',
        'order_id',
        'claim_type',
        'claimed_amount',
        'approved_amount',
        'incident_description',
        'photo_urls',
        'status',
        'expected_review_hours',
        'max_coverage_amount',
        'reimbursement_mode',
        'admin_notes',
    ];

    protected $casts = [
        'claimed_amount' => 'decimal:2',
        'approved_amount' => 'decimal:2',
        'max_coverage_amount' => 'decimal:2',
        'photo_urls' => 'array',
        'expected_review_hours' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function parcel(): BelongsTo
    {
        return $this->belongsTo(Parcel::class);
    }
}
