<?php

namespace Modules\Automations\Domain\Factories;
use App\Core\Contracts\AutomationAddOn\Factories\AutomationAddOnEntityFactoryInterface;
use Modules\Automations\Domain\Entities\AutomationsLoadAutomationAddOnEntity;

/**
 * Class AutomationsLoadAutomationAddOnEntityFactory
 * @package Modules\Automations
 */
class AutomationsLoadAutomationAddOnEntityFactory implements AutomationAddOnEntityFactoryInterface
{
    /**
     * @property  $entity
     * @return AutomationsLoadAutomationAddOnEntity
     */
    static function create($entity): AutomationsLoadAutomationAddOnEntity
    {
        return new AutomationsLoadAutomationAddOnEntity(
            $entity->id,
            $entity->alias,
            $entity->x,
            $entity->y,
            AutomationsLoadAutomationAddOnOptionsCollectionFactory::create( $entity->automationAddOnOption ),
         );
    }
}

