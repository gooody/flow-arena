<?php

namespace Modules\Automations\Domain\Factories;
use App\Core\Contracts\AddOn\Factories\AddOnEntityFactoryInterface;
use Modules\Automations\Domain\Entities\AutomationsCreateAddOnEntity;

/**
 * Class AutomationsCreateAddOnEntityFactory
 * @package Modules\Automations
 */
class AutomationsCreateAddOnEntityFactory implements AddOnEntityFactoryInterface
{
    /**
     * @property  $entity
     * @return AutomationsCreateAddOnEntity
     */
    static function create($entity): AutomationsCreateAddOnEntity
    {
        return new AutomationsCreateAddOnEntity(
            $entity->alias,
         );
    }
}

