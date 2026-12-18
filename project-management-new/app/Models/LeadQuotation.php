<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeadQuotation extends Model
{
    protected $table = 'lead_quotation';

    protected $fillable = [
        'lead_id','user_id','lead_quotation_file'
    ];

    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }

    public function auth()
    {
        return $this->belongsTo(User::class, 'auth_id');
    }


}
