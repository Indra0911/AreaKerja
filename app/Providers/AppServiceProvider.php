<?php

namespace App\Providers;
use Illuminate\Support\Facades\View;
use App\Models\Admin;
use App\Models\SuperAdmin;
use App\Models\Perusahaan;
use Illuminate\Support\Facades\Auth;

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
        View::composer('*', function ($view) {
            if (Auth::check()) {
                $admin = Admin::where('user_id', Auth::id())->first();
                $view->with('admin', $admin);
            }
        });
        View::composer('*', function ($view) {
            if (Auth::check()) {
                $superadmin = SuperAdmin::where('user_id', Auth::id())->first();
                $view->with('superadmin', $superadmin);
            }
        });
        View::composer('*', function ($view) {
        if (Auth::check()) {
            $perusahaan = Perusahaan::where('user_id', Auth::id())->first();
            $view->with('perusahaan', $perusahaan);
        }
    });
    }
}
