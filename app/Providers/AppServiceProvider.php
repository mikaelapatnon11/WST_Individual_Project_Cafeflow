<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;

use App\Models\Coffee;
use App\Models\User;

use App\Policies\V1\CoffeePolicy;
use App\Policies\V1\UserPolicy;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Coffee models are protected by CoffeePolicy
        Gate::policy(Coffee::class, CoffeePolicy::class);

        // User models are protected by UserPolicy
        Gate::policy(User::class, UserPolicy::class);
    }
}
