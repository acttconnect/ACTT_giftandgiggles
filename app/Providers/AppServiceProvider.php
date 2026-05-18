<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate; 
use Illuminate\Support\Facades\View;
use App\Models\Category;
use App\Models\User;
use App\Models\NotificationUser;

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


    
        Gate::define('admin-only', function (User $user) {
            return $user->role === 'admin';
        });

  
        Gate::define('is-vendor', function (User $user) {
            return $user->role === 'vendor';
        }); 


View::composer(['layouts.frontend', 'components.frontend.header'], function ($view) {

    // categories (already hai)
    $categories = Category::whereNull('parent_id')
        ->with('children')
        ->get();

    // 🔔 notifications
    if (auth()->check()) {

        $notifications = NotificationUser::with('notification')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        $unreadCount = NotificationUser::where('user_id', auth()->id())
            ->where('is_read', 0)
            ->count();

    } else {
        $notifications = collect(); // 👈 better than []
        $unreadCount = 0;
    }

    // 👇 sab ek saath pass karo
    $view->with([
        'categories' => $categories,
        'notifications' => $notifications,
        'unreadCount' => $unreadCount,
    ]);
});
    } 
}