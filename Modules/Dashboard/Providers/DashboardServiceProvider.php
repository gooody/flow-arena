<?php

namespace Modules\Dashboard\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use Nwidart\Modules\Traits\PathNamespace;

class DashboardServiceProvider extends ServiceProvider
{
    use PathNamespace;

    protected string $name = 'Dashboard';

    protected string $nameLower = 'dashboard';

    /**
     * Boot the application events.
     */
    public function boot(): void
    { }

    /**
     * Register the service provider.
     */
    public function register(): void
    { }
}
