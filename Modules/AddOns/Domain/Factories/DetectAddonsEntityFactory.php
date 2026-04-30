<?php

namespace Modules\AddOns\Domain\Factories;
use App\Core\Contracts\AddOn\Factories\AddOnEntityFactoryInterface;
use Modules\AddOns\Domain\Entities\DetectAddonsEntity;

/**
 * Class DetectAddonsEntityFactory
 * @package Modules\AddOns
 */
class DetectAddonsEntityFactory implements AddOnEntityFactoryInterface
{
    /**
     * @param $entity
     * @return DetectAddonsEntity
     */
    static function create($entity): DetectAddonsEntity
    {
        return new DetectAddonsEntity(
            $entity->id,
            $entity->version,
            $entity->status,
            $entity->alias,
            $entity->block_type,
            $entity->title,
            $entity->description,
            $entity->language
        );
    }
}

