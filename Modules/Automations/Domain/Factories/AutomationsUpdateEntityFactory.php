<?php

namespace Modules\Automations\Domain\Factories;
use App\Core\Contracts\Automation\Factories\AutomationEntityFactoryInterface;
use Modules\Automations\Domain\Entities\AutomationsUpdateEntity;

/**
 * Class AutomationsUpdateEntityFactory
 * @package Modules\Automations
 */
class AutomationsUpdateEntityFactory implements AutomationEntityFactoryInterface
{
    /**
     * @param object $entity
     * @return AutomationsUpdateEntity
     */
    static function create($entity): AutomationsUpdateEntity
    {
        return new AutomationsUpdateEntity(
            $entity->id,
            $entity->title,
            $entity->status,
        );
    }
}

