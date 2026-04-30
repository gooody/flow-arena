<?php

namespace Modules\AddOns\Domain\Factories;
use App\Core\Contracts\AddOn\Factories\AddOnEntityFactoryInterface;
use Modules\AddOns\Domain\Entities\AddOnsListEntity;

/**
 * Class AddOnsListEntityFactory 
 * @package Modules\AddOns
 */
class AddOnsListEntityFactory implements AddOnEntityFactoryInterface
{
    /**
     * @property  $entity
     * @return AddOnsListEntity
     */
    static function create($entity): AddOnsListEntity
    {
        return new AddOnsListEntity(
            $entity->id,
            $entity->alias,
            $entity->title,
            $entity->status,
            $entity->description
         );
    }
}

