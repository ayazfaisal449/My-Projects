<?php
namespace App\Providers;

use App\Services\TwilioService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton('twilio-service', function ($app) {
            return new TwilioService();
        });
        $this->app->bind('quote-service', function () {
            return new \App\Services\QuoteService();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
