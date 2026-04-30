<?php

namespace Modules\AddOns\Domain\Factories;
use App\Core\Contracts\AddOn\Factories\AddOnEntityFactoryInterface;
use Modules\AddOns\Domain\Entities\AddOnsLoadEntity;

/**
 * Class AddOnsLoadEntityFactory
 * @package Modules\AddOns
 */
class AddOnsLoadEntityFactory implements AddOnEntityFactoryInterface
{
    /**
     * @param object $entity
     * @return AddOnsLoadEntity
     */
    static function create($entity): AddOnsLoadEntity
    {
        return new AddOnsLoadEntity(
            $entity->id,
            $entity->alias,
            $entity->title,
            $entity->status,
            $entity->language,
            $entity->description,
            $entity->version,
            $entity->created_at,
            $entity->updated_at
        );
    }
}

