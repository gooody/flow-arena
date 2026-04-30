<?php

namespace Modules\Automations\Domain\Factories;
use App\Core\Contracts\Automation\Factories\AutomationEntityFactoryInterface;
use Modules\Automations\Domain\Entities\AutomationsCreateEntity;

/**
 * Class AutomationsCreateFactory
 * @package Modules\Automations
 */
class AutomationsCreateFactory implements AutomationEntityFactoryInterface
{
    /**
     * @param $entity
     * @return AutomationsCreateEntity
     */
    static function create($entity): AutomationsCreateEntity
    {
        return new AutomationsCreateEntity(
            $entity->id,
        );
    }
}

