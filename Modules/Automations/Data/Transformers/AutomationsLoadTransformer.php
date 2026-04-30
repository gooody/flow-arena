<?php

namespace Modules\Automations\Data\Transformers;

use App\Common\Base\Transformers\AbstractTransformer;
use Modules\Automations\Domain\Entities\AutomationsLoadEntity;

/**
 * Class AutomationsLoadTransformer
 * @package Modules\Automations
 * @property  AutomationsLoadEntity $automation
 */
class AutomationsLoadTransformer extends AbstractTransformer
{
    public function __construct(
        private AutomationsLoadEntity $automation
    )
    { }

    protected function transform(): array
    {
        return [
            'automation' => [
                'id' => $this->automation->getId(),
                'uniqid' => $this->automation->getUniqid(),
                'title' => $this->automation->getTitle(),
                'status' => $this->automation->getStatus(),
                'addOnAlias' => $this->automation->getAddOnAlias(),
                'addOns' => $this->prepareAddOns(), 
                'expansionPoints' => $this->prepareExpansionPoints(),
            ]
        ];
    }


    private function prepareAddOns() 
    {
        $addOns = [];
        foreach($this->automation->getAutomationAddOn() AS $addOn) {
            $optionValues = [];
            foreach($addOn->getAutomationAddOnOption() AS $options) {
                $optionValues[$options->getOption()] = $options->getValue();
            }

            $addOns[] = [
                'id'=> $addOn->getId(),
                'alias'=> $addOn->getAlias(),
                'x'=> $addOn->getX(),
                'y'=> $addOn->getY(),
                'values' => $optionValues,
            ];
        }

        return $addOns;
    }

    private function prepareExpansionPoints()
    {
        $expansionPoints = [];
        foreach($this->automation->getAutomationExpansionPoint() AS $expansionPoint) {
            $expansionPoints[] = [
                'id'=> $expansionPoint->getId(),
                'from'=> $expansionPoint->getFromAutomationAddOnId(),
                'to'=> $expansionPoint->getToAutomationAddOnId(),
                'key'=> $expansionPoint->getKey(),
                "label" => $expansionPoint->getLabel(),
                'aNode'=> [
                    'id'=> $expansionPoint->getId(),
                    'x'=> $expansionPoint->getX(),
                    'y'=> $expansionPoint->getY(),                    
                ],
            ];
        }
        return $expansionPoints;
    }
}
