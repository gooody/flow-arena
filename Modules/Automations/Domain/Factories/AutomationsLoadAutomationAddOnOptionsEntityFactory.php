<?php

namespace Modules\Automations\Domain\Factories;
use App\Core\Contracts\AutomationAddOnOption\Factories\AutomationAddOnOptionEntityFactoryInterface;
use Modules\Automations\Domain\Entities\AutomationsLoadAutomationAddOnOptionsEntity;

/**
 * Class AutomationsLoadAutomationAddOnOptionsEntityFactory
 * @package Modules\Automations
 */
class AutomationsLoadAutomationAddOnOptionsEntityFactory implements AutomationAddOnOptionEntityFactoryInterface
{
    /**
     * @param $entity
     * @return AutomationsLoadAutomationAddOnOptionsEntity
     */
    static function create($entity): AutomationsLoadAutomationAddOnOptionsEntity
    {
        return new AutomationsLoadAutomationAddOnOptionsEntity(
            $entity->option,
            $entity->value
        );
    }
}

