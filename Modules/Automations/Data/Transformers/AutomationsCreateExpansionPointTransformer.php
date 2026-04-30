<?php

namespace Modules\Automations\Data\Transformers;

use App\Common\Base\Transformers\AbstractTransformer;
use Modules\Automations\Domain\Entities\AutomationsCreateExpansionPointEntity;

/**
 * Class AutomationsCreateExpansionPointTransformer
 * @package Modules\Automations
 * @property  AutomationsCreateExpansionPointEntity $automationExpansionPoint
 */
class AutomationsCreateExpansionPointTransformer extends AbstractTransformer
{
    public function __construct(
        private AutomationsCreateExpansionPointEntity $automationExpansionPointEntity
    )
    { }

    protected function transform(): array
    {
        $expansionPoints[] = [
            'id'=> $this->automationExpansionPointEntity->getId(),
            'from'=> $this->automationExpansionPointEntity->getFromAutomationAddOnId(),
            'to'=> $this->automationExpansionPointEntity->getToAutomationAddOnId(),
            'key'=> $this->automationExpansionPointEntity->getKey(),
            "label" => $this->automationExpansionPointEntity->getLabel(),
            'aNode'=> [
                'id'=> $this->automationExpansionPointEntity->getId(),
                'x'=> $this->automationExpansionPointEntity->getX(),
                'y'=> $this->automationExpansionPointEntity->getY(),                    
            ],
        ];
        
        return [
            "automation" => [
                'expansionPoints' => $expansionPoints, 
            ]
        ];
    }
}
