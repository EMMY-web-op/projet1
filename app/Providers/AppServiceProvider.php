<?php

namespace App\Providers;

use App\Http\Middleware\RoleMiddleware;
use App\Http\Middleware\SetLocaleFromSession;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use App\Models\Models\Message;
use Illuminate\Support\ServiceProvider;
use App\Models\Models\Alert;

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
        // Ensure aliases exist even if Kernel aliases are not loaded
        Route::aliasMiddleware('role', RoleMiddleware::class);
        Route::aliasMiddleware('locale', SetLocaleFromSession::class);

        // Share unread messages count for nav badge
        View::composer('*', function ($view) {
            try {
                $uid = auth()->id();
                $unread = $uid ? Message::where('recipient_id', $uid)->whereNull('read_at')->count() : 0;
                $view->with('navUnreadMessages', $unread);
            } catch (\Throwable $e) {
                // ignore if DB not ready
            }
        });
    }
}
