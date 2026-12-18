<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LibraryBook extends Model
{
    protected $fillable = [
        'isbn', 'barcode', 'title', 'author', 'publisher', 'course_id',
        'total_copies', 'available_copies', 'shelf_location', 'is_digital', 'digital_url',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
