<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Testing extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'employee_id',
        'project_id',
        'testing_type',

        'competitive_website_analysis',
        'competitive_website_analysis_remark',

        'create_sitemap',
        'create_sitemap_remark',

        'design_wirefram',
        'design_wirefram_remark',

        'choose_color_scheme',
        'choose_color_scheme_remark',

        'incorporate_data_visualizations',
        'incorporate_data_visualizations_remark',

        'structure_text_for_readability',
        'structure_text_for_readability_remark',

        'image_compression',
        'image_compression_remark',

        'descriptive_text',
        'descriptive_text_remark',

        'feature_functionality_check',
        'feature_functionality_check_remark',

        'form_validation',
        'form_validation_remark',

        'linked_intregation',
        'linked_intregation_remark',

        'navigation',
        'navigation_remark',

        'database_intregation',
        'database_intregation_remark',

        'payment_gateway',
        'payment_gateway_remark',

        'ui_design',
        'ui_design_remark',

        'contact_verification',
        'contact_verification_remark',

        'readability',
        'readability_remark',

        'accessebility',
        'accessebility_remark',

        'os',
        'os_remark',

        'device',
        'device_remark',

        'vernabilities_reduction',
        'vernabilities_reduction_remark',

        'data_security',
        'data_security_remark',

        'authentication',
        'authentication_remark',

        'autherization',
        'autherization_remark',

        'seo_health_check',
        'seo_health_check_remark',

        'anylitic_tracking',
        'anylitic_tracking_remark',

        'backup_recovery',
        'backup_recovery_remark',

        'browser',
        'browser_remark',

        'loadspeed',
        'loadspeed_remark',

        'responsive',
        'responsive_remark',

        'scalibility',
        'scalibility_remark',

        'resource_utilization',
        'resource_utilization_remark',

        // NEW CRM fields
        'auth_id',
        'company_id'
    ];

    public function employee()
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

    public function project()
{
    return $this->belongsTo(Project::class, 'project_id');
}

    public function auth()
    {
        return $this->belongsTo(User::class, 'auth_id');
    }

    public function company()
    {
        return $this->belongsTo(User::class, 'company_id');
    }
}
