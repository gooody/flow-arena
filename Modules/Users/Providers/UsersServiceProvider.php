<?php

namespace Modules\Users\Providers;

use Illuminate\Support\ServiceProvider;
use Nwidart\Modules\Traits\PathNamespace;

class UsersServiceProvider extends ServiceProvider
{
    use PathNamespace;

    protected string $name = 'Users';

    protected string $nameLower = 'users';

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
