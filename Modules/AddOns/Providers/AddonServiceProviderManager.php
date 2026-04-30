<?php

namespace Modules\AddOns\Providers;

use Illuminate\Support\Facades\Storage;

class AddonServiceProviderManager
{
    private array $modules = [];

    function __construct() 
    {
        $this->loadModulesJson();
    }

    private function loadModulesJson() 
    {
        $path = Storage::disk('local')->path('addon-providers.php');

        if (file_exists($path)) {
            $this->modules = include $path;
        }
    }


    public function getAddonsServiceProviders(): array
    {
        return $this->modules;
    }    

}
