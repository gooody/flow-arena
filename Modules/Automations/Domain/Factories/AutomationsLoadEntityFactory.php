<?php

namespace Modules\Automations\Domain\Factories;
use App\Core\Contracts\Automation\Factories\AutomationEntityFactoryInterface;
use Modules\Automations\Domain\Entities\AutomationsLoadEntity;

/**
 * Class AutomationsLoadEntityFactory
 * @package Modules\Automations
 */
class AutomationsLoadEntityFactory implements AutomationEntityFactoryInterface
{
    /**
     * @param $entity
     * @return AutomationsLoadEntity
     */
    static function create($entity): AutomationsLoadEntity
    {
        return new AutomationsLoadEntity(
            $entity->id,
            $entity->uniqid,
            $entity->title,
            $entity->status,
            $entity->add_on_alias,
            AutomationsLoadAutomationAddOnCollectionFactory::create( $entity->automationAddOn ),
            AutomationsLoadAutomationExpansionPointCollectionFactory::create( $entity->automationExpansionPoint )
        );
    }
}

