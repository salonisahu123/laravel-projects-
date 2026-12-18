<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Services\NotificationService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Schema::defaultStringLength(191);
        \Illuminate\Pagination\Paginator::useBootstrapFive();

        // Share dynamic notifications with topbar
        View::composer('layouts.topbar', function ($view) {
            if (Auth::check()) {
                try {
                    $businessId = session('active_business_id', Auth::user()->active_business_id);
                    $notificationsData = NotificationService::getNotifications($businessId);
                    $view->with('notificationsData', $notificationsData);
                } catch (\Exception $e) {
                    $view->with('notificationsData', (object)[
                        'all' => collect(),
                        'messages' => collect(),
                        'alerts' => collect(),
                        'unread_count' => 0,
                        'all_count' => 0,
                        'messages_count' => 0,
                        'alerts_count' => 0,
                    ]);
                }
            }
        });
    }
}
