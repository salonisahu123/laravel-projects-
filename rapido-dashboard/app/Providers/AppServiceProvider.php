<?php

namespace App\Providers;

use App\Models\AppNotification;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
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
        Paginator::useBootstrapFive();

        // Share notifications with layouts.app
        View::composer('layouts.app', function ($view) {
            try {
                if (Schema::hasTable('app_notifications')) {
                    $unreadCount = AppNotification::unread()->count();
                    $totalNotificationsCount = AppNotification::count();
                    $recentNotifications = AppNotification::latest()->take(15)->get();
                    $view->with(compact('unreadCount', 'totalNotificationsCount', 'recentNotifications'));
                } else {
                    $view->with(['unreadCount' => 0, 'totalNotificationsCount' => 0, 'recentNotifications' => collect()]);
                }
            } catch (\Throwable $e) {
                $view->with(['unreadCount' => 0, 'totalNotificationsCount' => 0, 'recentNotifications' => collect()]);
            }
        });
    }
}
