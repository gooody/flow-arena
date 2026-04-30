<?php

namespace Modules\Automations\Domain\Factories;
use App\Core\Contracts\AutomationExpansionPoint\Factories\AutomationExpansionPointEntityFactoryInterface;
use Modules\Automations\Domain\Entities\AutomationsAddAddonExpansionPointEntity;

/**
 * Class AutomationsAddAddonExpansionPointEntityFactory
 * @package Modules\Automations
 */
class AutomationsAddAddonExpansionPointEntityFactory implements AutomationExpansionPointEntityFactoryInterface
{
    /**
     * @param $entity
     * @return AutomationsAddAddonExpansionPointEntity
     */
    static function create($entity): AutomationsAddAddonExpansionPointEntity
    {
        return new AutomationsAddAddonExpansionPointEntity(
            $entity->id,
            $entity->automation_id,
            $entity->from_automation_add_on_id,
            $entity->to_automation_add_on_id,
            $entity->x,
            $entity->y,
            $entity->key,
            $entity->label
        );
    }
}

