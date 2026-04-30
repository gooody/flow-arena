<?php

namespace Modules\AddOns\Data\Transformers;

use App\Common\Base\Transformers\AbstractTransformer;
use Modules\AddOns\Domain\Entities\AddOnsListCollection;
use App\Core\Enums\AddOnStatus;

/**
 * Class AddOnsListTransformer
 * @package Modules\AddOns
 *
 * @property  AddOnsListCollection $addOnsListCollection
 */
class AddOnsListTransformer extends AbstractTransformer
{
    public function __construct(
        private AddOnsListCollection $addOnsListCollection
    )
    { }

    protected function transform(): array
    {
        $list = [];
        foreach ($this->addOnsListCollection AS $addOn) {
            $list[] = [ 
                'id' => $addOn->getId(), 
                'alias' => $addOn->getAlias(), 
                'title' => $addOn->getTitle(), 
                'status'=> AddOnStatus::from( $addOn->getStatus() )->label(),
                'description'=>$addOn->getDescription(), 
            ];            
        }
        return [
            "list" => $list
        ];
    }
}
