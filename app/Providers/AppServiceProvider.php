<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\View\Components\Layouts\Header as HeaderComponent;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        require_once app_path('HelperFunctions.php');

        // Create singleton object for header component
        $this->app->singleton(HeaderComponent::class, function ($app) {
            return new HeaderComponent();
        });

        $this->runAppOnSecure();
    }

    public function runAppOnSecure()
    {
        if ($this->app->environment('production') 
            && ! in_array(request()->getHttpHost(), ['localhost', '127.0.0.1'])
            && env('FORCE_SECURE')
        ) {
            \URL::forceScheme('https');
        }
    }
}
