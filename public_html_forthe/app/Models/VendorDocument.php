<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VendorDocument extends Model
{
    use HasFactory;

    protected $table = 'vendor_documents';

    protected $fillable = [
        'auth_id',
        'vendor_id',
        'excel_form_file',
        'portfolio_pdf_file',
        'website_url',
        'linkedin_url',
        'reference_one',
        'reference_two',
        'reference_three',
        'documents_completed',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'documents_completed' => 'boolean',
            'status' => 'boolean',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    // vendor_documents.auth_id -> users.id
    public function user()
    {
        return $this->belongsTo(User::class, 'auth_id', 'id');
    }

    // vendor_documents.vendor_id -> user_vendor_details.id
    public function vendor()
    {
        return $this->belongsTo(UserVendorDetail::class, 'vendor_id', 'id');
    }

    // vendor_reviews.vendor_document_id -> vendor_documents.id
    public function vendorReview()
    {
        return $this->hasOne(VendorReview::class, 'vendor_document_id', 'id');
    }
}