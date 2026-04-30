<?php

namespace Modules\AppUtils\Services;
use Illuminate\Console\Application as Artisan;

/**
 * Class ModuleHiderService
 * @package Modules\AppUtils 
 */
class ModuleHiderService 
{
    function __construct() 
    {
        $this->execute();
    }

    /**
     * Hiding unnecessary modules from the artisan list
     */
    private function execute()
    {
        Artisan::starting(function ($artisan) {
            $hidedModules = config('modules.hidden');
            foreach ($artisan->all() as $name => $command) {
                 if (in_array($name, $hidedModules)) {
                     $command->setHidden(true);
                 }
            }
        });
    }
}

