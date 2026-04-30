<?php

namespace Modules\Spa\Providers;

use Illuminate\Support\ServiceProvider;
use Nwidart\Modules\Traits\PathNamespace;

class SpaServiceProvider extends ServiceProvider
{
    use PathNamespace;

    protected string $name = 'Spa';

    protected string $nameLower = 'spa';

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
