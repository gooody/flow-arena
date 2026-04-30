<?php

namespace Modules\UserGroups\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use Nwidart\Modules\Traits\PathNamespace;

class UserGroupsServiceProvider extends ServiceProvider
{
    use PathNamespace;

    protected string $name = 'UserGroups';

    protected string $nameLower = 'usergroups';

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
