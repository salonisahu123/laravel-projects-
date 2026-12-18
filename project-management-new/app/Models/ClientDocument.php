<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClientDocument extends Model
{
    use HasFactory;

    protected $table = 'client_documents';

    protected $fillable = [
        'client_id',
        'document_title',
        'document_type',
        'file_path',
        'original_name',
        'file_size',
        'file_extension',
        'uploaded_by',
        'notes',
    ];

    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function getFileUrlAttribute(): string
    {
        return asset($this->file_path);
    }

    public function getFormattedTypeAttribute(): string
    {
        return match ($this->document_type) {
            'employee_doc' => 'Employee / Staff Doc',
            'contract'     => 'Contract',
            'agreement'    => 'Service Agreement',
            'kyc'          => 'KYC / ID Proof',
            'gst'          => 'GST / Registration',
            'proposal'     => 'Proposal / SOW',
            default        => 'General Document',
        };
    }

    public function getBadgeClassAttribute(): string
    {
        return match ($this->document_type) {
            'employee_doc' => 'bg-info-subtle text-info border border-info-subtle',
            'contract'     => 'bg-primary-subtle text-primary border border-primary-subtle',
            'agreement'    => 'bg-success-subtle text-success border border-success-subtle',
            'kyc'          => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
            'gst'          => 'bg-secondary-subtle text-secondary border border-secondary-subtle',
            'proposal'     => 'bg-indigo-subtle text-indigo border',
            default        => 'bg-light text-dark border',
        };
    }

    public function getIconClassAttribute(): string
    {
        $ext = strtolower($this->file_extension ?: pathinfo($this->file_path, PATHINFO_EXTENSION));
        return match ($ext) {
            'pdf'          => 'ri-file-pdf-fill text-danger',
            'doc', 'docx'  => 'ri-file-word-fill text-primary',
            'xls', 'xlsx'  => 'ri-file-excel-fill text-success',
            'jpg', 'jpeg', 'png', 'webp' => 'ri-image-fill text-info',
            'zip', 'rar'   => 'ri-file-zip-fill text-warning',
            default        => 'ri-file-text-fill text-secondary',
        };
    }
}
