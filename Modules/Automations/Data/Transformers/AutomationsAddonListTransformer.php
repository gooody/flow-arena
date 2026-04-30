<?php

namespace Modules\Automations\Data\Transformers;

use App\Common\Base\Transformers\AbstractTransformer;
use Modules\Automations\Domain\Entities\AutomationsAddonListCollection;

/**
 * Class AutomationsAddonListTransformer
 * @package Modules\Automations
 * @property  AutomationsAddonListCollection $automationsAddonListCollection
 */
class AutomationsAddonListTransformer extends AbstractTransformer
{
    public function __construct(
        private AutomationsAddonListCollection $automationsAddonListCollection
    )
    { }

    protected function transform(): array
    {
        $addons = [];
        foreach($this->automationsAddonListCollection AS $addon) {
            $addons[] = [
                'id' => $addon->getId(), 
                'title' => $addon->getTitle(), 
                'alias'=> $addon->getAlias(), 
                'block_type'=> $addon->getBlockType(), 
            ];
        }

        return [
            "addons" => $addons,
        ];
    }
}
