<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Contact;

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
        View::composer('theme', function ($view) {
            $notifications = Contact::where('lire', 0)
                ->latest()
                ->take(10)
                ->get();

            $unreadCount = Contact::where('lire', 0)->count();

            $view->with('notifications', $notifications);
            $view->with('unreadCount', $unreadCount);
        });
    }
}