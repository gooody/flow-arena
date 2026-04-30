<?php

namespace Modules\Automations\Domain\Factories;
use App\Core\Contracts\AutomationAddOn\Factories\AutomationAddOnEntityFactoryInterface;
use Modules\Automations\Domain\Entities\AutomationsAddAddonEntity;

/**
 * Class AutomationsAddAddonEntityFactory
 * @package Modules\Automations
 */
class AutomationsAddAddonEntityFactory implements AutomationAddOnEntityFactoryInterface
{
    /**
     * @property  $entity
     * @return AutomationsAddAddonEntity
     */
    static function create($entity): AutomationsAddAddonEntity
    {
        return new AutomationsAddAddonEntity(
            $entity->automationId,
            $entity->addOnId,
            $entity->alias,
            $entity->x,
            $entity->y
        );
    }
}

