<?php

namespace Modules\Automations\Domain\Factories;
use App\Core\Contracts\AutomationExpansionPoint\Factories\AutomationExpansionPointEntityFactoryInterface;
use Modules\Automations\Domain\Entities\AutomationsLoadAutomationExpansionPointEntity;

/**
 * Class AutomationsLoadAutomationExpansionPointEntityFactory
 * @package Modules\Automations
 */
class AutomationsLoadAutomationExpansionPointEntityFactory implements AutomationExpansionPointEntityFactoryInterface
{
    /**
     * @property  $entity
     * @return AutomationsLoadAutomationExpansionPointEntity
     */
    static function create($entity): AutomationsLoadAutomationExpansionPointEntity
    {
        return new AutomationsLoadAutomationExpansionPointEntity(
            $entity->id,
            $entity->from_automation_add_on_id,
            $entity->to_automation_add_on_id,
            $entity->key,
            $entity->label,
            $entity->x,
            $entity->y
         );
    }
}

