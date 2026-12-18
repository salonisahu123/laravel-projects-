<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    protected $fillable = [
        'fb_lead_id','lead_type','company_name','name',
        'lead_status_id','lead_owner_id','auth_id','lead_source_id',
        'address','city','state','district','country',
        'phone','website','label_id','description'
    ];

    public function status()
    {
        return $this->belongsTo(LeadStatus::class, 'lead_status_id');
    }

    public function source()
    {
        return $this->belongsTo(LeadSource::class, 'lead_source_id');
    }

    public function company()
    {
        return $this->belongsTo(User::class, 'company_id');
    }

    public function leadowner()
    {
        return $this->belongsTo(User::class, 'lead_owner_id');
    }

    public function label()
    {
        return $this->belongsTo(Label::class, 'label_id');
    }

    public function auth()
    {
        return $this->belongsTo(User::class, 'auth_id');
    }

    public function follows()
    {
        return $this->hasMany(LeadFollow::class);
    }

    public function negotiations()
    {
        return $this->hasMany(LeadNegotiation::class);
    }

    public function quotation1()
    {
        return $this->hasMany(LeadQuotation::class, 'lead_id');
    }

    public function quotation() {
         return $this->hasOne(LeadQuotation::class, 'lead_id');
    }

}
