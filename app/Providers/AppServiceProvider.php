<?php

namespace App\Providers;

use App\Models\Topic;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Pagination links styled with Bootstrap 5.
        Paginator::useBootstrapFive();

        // Password policy used by registration, profile and user management:
        // at least 8 characters with letters and numbers.
        Password::defaults(fn () => Password::min(8)->letters()->numbers());

        // Data the sidebar needs on every page.
        View::composer('layouts.partials.sidebar', function ($view) {
            $user = auth()->user();
            $view->with('sidebarTopics', Topic::orderBy('id')->get());
            $view->with('pendingCount', $user ? $user->recommendations()->pending()->count() : 0);
        });
    }
}
