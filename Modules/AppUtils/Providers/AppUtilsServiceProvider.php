<?php

namespace Modules\AppUtils\Providers;

use Illuminate\Support\ServiceProvider;
use Nwidart\Modules\Traits\PathNamespace;
use Modules\AppUtils\Services\ModuleHiderService;

class AppUtilsServiceProvider extends ServiceProvider
{
    use PathNamespace;

    protected string $name = 'AppUtils';

    protected string $nameLower = 'apputils';

    /**
     * Boot the application events.
     */
    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            new ModuleHiderService();
        }
    }

    /**
     * Register the service provider.
     */
    public function register(): void
    { }

}
