<?php

namespace App\Providers;

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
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
        Schema::defaultStringLength(191);

        Validator::extend('custom_mobile', function ($attribute, $value, $parameters, $validator) {
            // تأكد من أن القيمة تبدأ بـ 05 وتحتوي على 10 أحرف
            return preg_match('/^05\d{8}$/', $value);
        });
    }
}
