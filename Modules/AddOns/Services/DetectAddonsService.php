<?php

namespace Modules\AddOns\Services;

use App\Common\Base\Services\AbstractService;
use Modules\AddOns\Data\Factories\DetectAddonModuleDTOFactory;
use Modules\AddOns\Exceptions\DetectAddonsProviderException;
use Modules\AddOns\Data\Transformers\DetectAddonsVitoComponentsTransformer; 
use Modules\AddOns\Data\Transformers\DetectAddonsProvidersTransformer; 
use Modules\AddOns\Services\DetectAddons\AddonsUpdater;

class DetectAddonsService extends AbstractService
{
    private array $paths = [];
    private array $modules = [];

    function __construct(
        private AddonsUpdater $addonsUpdater
    )
    {
        $this->paths = config('add-ons.locations');
    }

    private function processModulesFolders()
    {
        foreach ($this->paths AS $path) {
            $directories = array_merge(
                            glob($path . '/*', GLOB_ONLYDIR),
                            glob($path . '/*/*', GLOB_ONLYDIR),
                        );

            foreach ($directories as $dir) {
                $composerFile = $dir . '/composer.json';
                
                if (!file_exists($composerFile)) {
                    continue;
                }

                $composerData = json_decode(file_get_contents($composerFile), true);
                $this->processModuleComposerJson($composerData);
            }
        }
    }

    private function processModuleComposerJson($composerData)
    {
        if (
            empty($composerData['extra']['flow-arena-module']) 
            || !$composerData['extra']['flow-arena-module']
            || empty($composerData['extra']['module-provider']) 
            || !$composerData['extra']['module-provider']
        ) {
            return;
        }        
        
        try 
        {
            $provider = new $composerData['extra']['module-provider']();
        } catch (\Throwable $err) {
            throw new DetectAddonsProviderException(
                ($composerData['extra']['module-name'] ?? $composerData['name'])
                ."\n".
                $err->getMessage()
            );
        }
         
         $this->modules[] = (new DetectAddonModuleDTOFactory())
             ->create(
                 $provider,
                 $composerData['version'],
             );
    }    

    private function update()
    {
        $this->addonsUpdater->init();

        foreach($this->modules AS $module) {
            $resultRepository = $this->addonsUpdater
                    ->addOrUpdateAddon($module);

            $moduleTitle = $module->getProvider()->getTitle();

            if ($resultRepository) {
                $this->info("Addon '{$moduleTitle}' updated");
            } else {
                $this->comment("Addon '{$moduleTitle}' is up to date");
            }
        }
        $this->addonsUpdater ->clear();
        return $this;
    }

    function prepareVitoComponents()
    {
        return (new DetectAddonsVitoComponentsTransformer($this->modules))
                    ->toArray();
    }

    function prepareProviders()
    {
        return (new DetectAddonsProvidersTransformer($this->modules))
                    ->toString();
    }


    public function process()
    {
        $this->processModulesFolders();
        $this->update();
        return $this;
    }

}

