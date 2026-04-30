<?php

namespace Modules\Automations\Data\Transformers;

use App\Common\Base\Transformers\AbstractTransformer;
use Modules\Automations\Data\DTO\AutomationsAddAddonResultDTO;

/**
 * Class AutomationsAddAddonTransformer
 * @package Modules\Automations
 * @property AutomationsAddAddonResultDTO $automationsAddAddon
 */
class AutomationsAddAddonTransformer extends AbstractTransformer
{
    public function __construct(
        private AutomationsAddAddonResultDTO $automationsAddAddon
    )
    { }

    protected function transform(): array
    {
        $addOn = $this->automationsAddAddon->getAutomationsAddAddon();
        $expansionPointFrom = $this->automationsAddAddon->getAutomationsAddAddonExpansionPoint();

        $optionValues = [];
        //foreach($addOn->getAutomationAddOnOption() AS $options) {
        //    $optionValues[$options->getOption()] = $options->getValue();
        //}

        return [
            "automation" => [
                    'addOns' =>[
                        [
                            'id' => $addOn->getId(),
                            'alias' => $addOn->getAlias(),
                            "x" => $addOn->getX(),
                            "y" => $addOn->getY(),
                            "values" =>$optionValues,
                        ],
                    ],
                    'expansionPoints' =>[
                        [
                            "id" => $expansionPointFrom->getId(),
                            "from" => $expansionPointFrom->getFromAutomationAddOnId(),
                            "to" => $expansionPointFrom->getToAutomationAddOnId(),
                            "aNode" => [
                                "id" => $expansionPointFrom->getId(),
                                "x" => $expansionPointFrom->getX(),
                                "y" => $expansionPointFrom->getY(),
                            ],
                            "key" => $expansionPointFrom->getKey(),
                            "label" => $expansionPointFrom->getLabel(),
                        ],
                    ]

            ]
        ];
    }
}
