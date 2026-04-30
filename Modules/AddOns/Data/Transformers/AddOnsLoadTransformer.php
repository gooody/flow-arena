<?php

namespace Modules\AddOns\Data\Transformers;

use App\Common\Base\Transformers\AbstractTransformer;
use Modules\AddOns\Domain\Entities\AddOnsLoadEntity;
use App\Core\Enums\AddOnStatus;

/**
 * Class AddOnsLoadTransformer
 * @package Modules\AddOns
 *
 * @property  AddOnsLoadEntity $addOn
 */
class AddOnsLoadTransformer extends AbstractTransformer
{
    public function __construct(
        private AddOnsLoadEntity $addOn
    )
    { }

    protected function transform(): array
    {
        return [
            "addon" => [
                'id' => $this->addOn->getId(),
                'alias'=> $this->addOn->getAlias(),
                'title' => $this->addOn->getTitle(),
                'status' => AddOnStatus::from( $this->addOn->getStatus() )->label(),
                'language' => $this->addOn->getLanguage(),
                'description' => $this->addOn->getDescription(),
                'version' => $this->addOn->getVersion(),
                'createdDate' => $this->addOn->getCreatedAt(),
                'lastUpdate' => $this->addOn->getUpdatedAt(),
                'specifications' => [
                // TODO:: this functionality
                    /*
                   
                        [
                            'title' => "Input Data 0",
                            'variables' => [
                                [
                                    'name'=> "Var name 0",
                                    'description'=> "Text 0 Text Text Text Text Text Text Text",
                                    'type'=> "string",      // string number boolean any 
                                ],
                                [
                                    'name'=> "Var name 0",
                                    'description'=> "Text 0 Text Text Text Text Text Text Text",
                                    'type'=> "string",
                                ],
                                [
                                    'name'=> "Var name 0",
                                    'description'=> "Text 0 Text Text Text Text Text Text Text",
                                    'type'=> "string",
                                ],
                            ]                            
                        ],
                        [
                            'title' => "Input Data 1",
                            'variables' => [
                                [
                                    'name'=> "Var name 0",
                                    'description'=> "Text 0 Text Text Text Text Text Text Text",
                                    'type'=> "string",      // string number boolean any 
                                ],
                                [
                                    'name'=> "Var name 0",
                                    'description'=> "Text 0 Text Text Text Text Text Text Text",
                                    'type'=> "string",
                                ],
                                [
                                    'name'=> "Var name 0",
                                    'description'=> "Text 0 Text Text Text Text Text Text Text",
                                    'type'=> "string",
                                ],
                            ]                            
                        ],
                    */
                ]                        
            ]
        ];
    }
}
