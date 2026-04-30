<?php

namespace Modules\Automations\Domain\Factories;
use App\Core\Contracts\AddOn\Factories\AddOnEntityFactoryInterface;
use Modules\Automations\Domain\Entities\AutomationsAddAddonFindEntity;

/**
 * Class AutomationsAddAddonFindEntityFactory
 * @package Modules\Automations
 */
class AutomationsAddAddonFindEntityFactory implements AddOnEntityFactoryInterface
{
    /**
     * @package Modules\Automations
     * @property  $entity
     * @return AutomationsAddAddonFindEntity
     */
    static function create($entity): AutomationsAddAddonFindEntity
    {
        return new AutomationsAddAddonFindEntity(
            $entity->alias,
         );
    }
}

