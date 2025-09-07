<?php

namespace App\Providers;

use App\Models\PermanentSubscription;
use App\Observers\SubscriptionObserver;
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
        PermanentSubscription::observe(SubscriptionObserver::class);
    }
}
