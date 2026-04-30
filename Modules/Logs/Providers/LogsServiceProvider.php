<?php

namespace Modules\Logs\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use Nwidart\Modules\Traits\PathNamespace;

class LogsServiceProvider extends ServiceProvider
{
    use PathNamespace;

    protected string $name = 'Logs';

    protected string $nameLower = 'logs';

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
