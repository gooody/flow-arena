<?php

namespace Modules\WorkflowEngine\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Modules\WorkflowEngine\Services\BootAddonService;

class RouteServiceProvider extends ServiceProvider
{
    protected string $name = 'WorkflowEngine';

    /**
     * Called before routes are registered.
     *
     * Register any model bindings or pattern based filters.
     */
    public function boot(): void
    {
        parent::boot();
        $this->bootAddons();
    }

    /**
     * bootAddons
     */
    protected function bootAddons(): void
    {
        $addonsServiceProviders = app()->tagged('AddonsServiceProviders');
        foreach($addonsServiceProviders AS $addOnsServiceProvider) {
            $bootAddonService = new BootAddonService( $addOnsServiceProvider->getAlias() );
            $addOnsServiceProvider->boot($bootAddonService);
        }
    }
}
