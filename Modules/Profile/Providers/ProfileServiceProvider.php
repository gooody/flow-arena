<?php

namespace Modules\Profile\Providers;

use Illuminate\Support\ServiceProvider;
use Nwidart\Modules\Traits\PathNamespace;

class ProfileServiceProvider extends ServiceProvider
{
    use PathNamespace;

    protected string $name = 'Profile';

    protected string $nameLower = 'profile';

    /**
     * Boot the application events.
     */
    public function boot(): void
    { }

    /**
     * Register the service provider.
     */
    public function register(): void
    {
        $this->app->register(RouteServiceProvider::class);
    }

}
