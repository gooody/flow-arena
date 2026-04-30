<?php

namespace Modules\AddOns\Data\Transformers;

use App\Common\Base\Transformers\AbstractTransformer;
use Modules\AddOns\Data\DTO\DetectAddonModuleDTO;

/**
 * Class DetectAddonsProvidersTransformer
 * @package Modules\AddOns
 *
 * @property  array $modules
 */
class DetectAddonsProvidersTransformer extends AbstractTransformer
{
    public function __construct(
        private array $modules
    )
    { }

    function transform(): string
    {
        $modules = [];
        foreach ($this->modules AS $module) {
            $modules[$module->getProvider()->getAlias()] = get_class( $module->getProvider() );
        }    

        return "<"."?php\n return " . var_export($modules, true) . ';';
    }
}
