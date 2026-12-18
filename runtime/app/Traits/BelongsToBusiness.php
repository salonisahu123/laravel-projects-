<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use App\Models\Business;

trait BelongsToBusiness
{
    /**
     * Boot the BelongsToBusiness trait.
     */
    public static function bootBelongsToBusiness(): void
    {
        static::addGlobalScope('active_business', function (Builder $builder) {
            // Bypass during artisan console commands / migrations / seeders
            if (app()->runningInConsole() && !app()->bound('simulate_web_test')) {
                return;
            }

            // Bypass on raw machine push routes (e.g. ZKTeco /iclock)
            if (request()->is('iclock/*')) {
                return;
            }

            // In API routes: if request passes explicit business_id or route param, let controller handle it
            if (request()->is('api/*') && (request()->filled('business_id') || request()->route('business_id'))) {
                return;
            }

            // In Web / Authenticated context
            if (auth()->check()) {
                $businessId = auth()->user()->active_business_id ?? session('active_business_id');
                if ($businessId) {
                    $table = $builder->getModel()->getTable();
                    $builder->where("{$table}.business_id", $businessId);
                }
            }
        });

        static::creating(function (Model $model) {
            if (auth()->check() && empty($model->business_id)) {
                $businessId = auth()->user()->active_business_id ?? session('active_business_id');
                if ($businessId) {
                    $model->business_id = $businessId;
                }
            }
        });
    }

    /**
     * Relationship to Business
     */
    public function business()
    {
        return $this->belongsTo(Business::class, 'business_id');
    }
}
