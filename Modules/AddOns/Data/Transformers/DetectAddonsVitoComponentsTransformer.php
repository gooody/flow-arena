<?php

namespace Modules\AddOns\Data\Transformers;

use App\Common\Base\Transformers\AbstractTransformer;
use Modules\AddOns\Data\DTO\DetectAddonModuleDTO;

/**
 * Class DetectAddonsVitoComponentsTransformer
 * @package Modules\AddOns
 * @property  array $modules
 */
class DetectAddonsVitoComponentsTransformer extends AbstractTransformer
{
    public function __construct(
        private array $modules
    )
    { }

    function transform(): array
    {
        return [
            'components' => $this->transformComponents(),
            'abstract' =>  $this->transformAbstracts(),
            'miscellaneous' =>  $this->transformMiscellaneous(),
        ];
    }

    //Components 
    private function transformComponents(): array
    {
        $components = [];
        foreach ($this->modules AS $module) {
            $components[] = $this->transformComponent($module);
        }
        return $components;
    }

    private function transformComponent(DetectAddonModuleDTO $module): array
    {
        return [
            "version" => $module->getVersion(),
            "alias" => $module->getProvider()->getAlias(),
            "frontServiceProvider" => $module->getProvider()->getFrontServiceProvider(),
            "title" => $module->getProvider()->getTitle(),
            "language" => $module->getProvider()->getLanguage()
        ];
    }

    // Abstract
    private function transformAbstracts(): array
    {
        $abstracts = [];
        foreach ($this->modules AS $module) {
            $moduleAbstracts = $module->getProvider()->getFrontAbstracts();
            if ($moduleAbstracts) {
                $abstracts = $abstracts + $moduleAbstracts;
            }
        }
        return $abstracts;
    }


    // Miscellaneous
    private function transformMiscellaneous(): array
    {
        $miscellaneous = [];
        foreach ($this->modules AS $module) {
            $moduleMiscellaneous = $module->getProvider()->getFrontMiscellaneous();
            if ($moduleMiscellaneous) {
                $miscellaneous = $miscellaneous + $moduleMiscellaneous;
            }
        }
        return $miscellaneous;
    }


}
