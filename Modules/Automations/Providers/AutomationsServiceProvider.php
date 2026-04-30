<?php

namespace Modules\Automations\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use Nwidart\Modules\Traits\PathNamespace;


class AutomationsServiceProvider extends ServiceProvider
{
    use PathNamespace;

    protected string $name = 'Automations';

    protected string $nameLower = 'automations';

    /**
     * Boot the application events.
     */
    public function boot(): void
    {
        $this->registerCommands();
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
            \Modules\Automations\Console\RunConsole::class,
        ]);
    }
}
