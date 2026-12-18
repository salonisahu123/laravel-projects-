<?php

namespace App\Providers;

use App\Services\PublicSiteDataService;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer(['partials.enquiry-modal', 'partials.header'], function ($view) {
            $view->with([
                'globalCourses' => PublicSiteDataService::getPublicCourses(),
                'globalDepartments' => PublicSiteDataService::getPublicDepartments(),
            ]);
        });
    }
}
