<?php

namespace App\Providers;

use App\Models\ApartmentBooking;
use App\Models\ApartmentImage;
use App\Models\Transaction;
use App\Observers\ApartmentBookingObserver;
use App\Observers\ApartmentImageObserver;
use App\Observers\TransactionObserver;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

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
        Transaction::observe(TransactionObserver::class);
        ApartmentBooking::observe(ApartmentBookingObserver::class);
//        ApartmentImage::observe(ApartmentImageObserver::class);
        Schema::defaultStringLength(191);
        Password::defaults(function () {
            return Password::min(6)
                ->letters()
                ->numbers()
                ->symbols()
                ->mixedCase();
        });
    }
}
