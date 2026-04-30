<?php

namespace Modules\Automations\Data\Transformers;

use App\Common\Base\Transformers\AbstractTransformer;
use Modules\Automations\Domain\Entities\AutomationsListCollection;

/**
 * Class AutomationsListTransformer
 * @package Modules\Automations
 * @property  AutomationsListCollection $automationsListCollection
 */
class AutomationsListTransformer extends AbstractTransformer
{
    public function __construct(
        private AutomationsListCollection $automationsListCollection
    )
    { }

    protected function transform(): array
    {
        $list = [];
        foreach($this->automationsListCollection AS $automation) {
            $list[] = [ 
                'id' => $automation->getId(),
                'title' => $automation->getTitle(),
                'status'=> $automation->getStatus(),
                'addOnAlias' => $automation->getAddOnAlias(),
            ];
        }

        return [
            "list" => $list
        ];
    }
}
