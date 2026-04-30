<?php

namespace Modules\WorkflowEngine\Providers;

use Illuminate\Support\ServiceProvider;
use Nwidart\Modules\Traits\PathNamespace;

class WorkflowEngineServiceProvider extends ServiceProvider
{
    use PathNamespace;

    protected string $name = 'WorkflowEngine';

    protected string $nameLower = 'workflow_engine';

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
