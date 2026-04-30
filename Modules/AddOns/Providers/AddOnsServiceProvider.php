<?php

namespace Modules\AddOns\Providers;

use Illuminate\Support\ServiceProvider;
use Nwidart\Modules\Traits\PathNamespace;
use Modules\AddOns\Providers\AddonServiceProviderManager;

class AddOnsServiceProvider extends ServiceProvider
{
    use PathNamespace;

    protected string $name = 'AddOns';

    protected string $nameLower = 'addons';

    /**
     * Boot the application events.
     */
    public function boot(): void
    {
        $this->registerCommands();
        $this->registerAddOns();
    }

    /**
     * Register the service provider.
     */
    public function register(): void
    {
        $this->app->register(RouteServiceProvider::class);
    }


    /**
     * Register commands in the format of Command::class
     */
    protected function registerCommands(): void
    {
        $this->commands([
            \Modules\AddOns\Console\DetectConsole::class,
        ]);
    }

    /**
     * Register the service provider.
     */
    public function registerAddOns(): void
    {
        $addonServiceProviderManager = new AddonServiceProviderManager();
        $this->app->tag(
            $addonServiceProviderManager->getAddonsServiceProviders(), 
            'AddonsServiceProviders'
        );
    }

}
