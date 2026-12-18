<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    use HasFactory;

    protected $fillable = [
        'batch_id',
        'batch_name',
        'assignment_name',
        'assignment_link',
        'assignment_date',
        'assignment_time',
        'assignment_pdf',
        'user_id',
    ];

    public function batch()
    {
        return $this->belongsTo(Batch::class);
    }
}
