<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VendorReview extends Model
{
    use HasFactory;

    protected $table = 'vendor_reviews';

    protected $fillable = [
        'auth_id',
        'vendor_id',
        'vendor_document_id',
        'category_selected',
        'excel_form_attached',
        'portfolio_pdf_attached',
        'references_added',
        'ethics_declaration',
        'is_submitted',
        'submitted_at',
        'review_status',
        'admin_remark',
    ];

    protected function casts(): array
    {
        return [
            'category_selected' => 'boolean',
            'excel_form_attached' => 'boolean',
            'portfolio_pdf_attached' => 'boolean',
            'references_added' => 'boolean',
            'ethics_declaration' => 'boolean',
            'is_submitted' => 'boolean',
            'submitted_at' => 'datetime',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    // vendor_reviews.auth_id -> users.id
    public function user()
    {
        return $this->belongsTo(User::class, 'auth_id', 'id');
    }

    // vendor_reviews.vendor_id -> user_vendor_details.id
    public function vendor()
    {
        return $this->belongsTo(UserVendorDetail::class, 'vendor_id', 'id');
    }

    // vendor_reviews.vendor_document_id -> vendor_documents.id
    public function vendorDocument()
    {
        return $this->belongsTo(VendorDocument::class, 'vendor_document_id', 'id');
    }
}