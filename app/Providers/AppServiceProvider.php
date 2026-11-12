<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Coffee;
use App\Policies\V1\CoffeePolicy;
use Illuminate\Support\Facades\Gate;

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
    // Coffee models are protected by CoffeePolicy
         Gate::policy(Coffee::class, CoffeePolicy::class);
    }
}
