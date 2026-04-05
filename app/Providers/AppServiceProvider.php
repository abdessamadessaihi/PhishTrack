<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Notification;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        View::composer('*', function ($view) {
            if (auth()->check()) {
                $notifs = Notification::where('user_id', auth()->id())
                            ->where('lu', false)
                            ->latest()
                            ->take(10)
                            ->get();
                $view->with('notifications', $notifs);
                $view->with('notifCount', $notifs->count());
            } else {
                $view->with('notifications', collect());
                $view->with('notifCount', 0);
            }
        });
    }
}