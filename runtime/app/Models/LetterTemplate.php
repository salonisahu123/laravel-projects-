<?php

namespace App\Models;

use App\Traits\BelongsToBusiness;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LetterTemplate extends Model
{
    use HasFactory, BelongsToBusiness;
    
    protected $fillable = [
        'business_id',
        'user_id',
        'title',
        'type',
        'description',
        'is_offer_letter',
        'template_file',
        'file_name',
        'content',
        'is_active',
    ];
}
