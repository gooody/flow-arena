<?php

namespace Modules\Automations\Domain\Factories;
use App\Core\Contracts\AddOn\Factories\AddOnEntityFactoryInterface;
use Modules\Automations\Domain\Entities\AutomationsAddonListEntity;

/**
 * Class AutomationsAddonListEntityFactory
 * @package Modules\Automations
 */
class AutomationsAddonListEntityFactory implements AddOnEntityFactoryInterface
{
    /**
     * @property $entity
     * @return AutomationsAddonListEntity
     */
    static function create($entity): AutomationsAddonListEntity
    {
        return new AutomationsAddonListEntity(
            $entity->id,
            $entity->title,
            $entity->alias,
            $entity->block_type
        );
    }
}

