<?php

namespace Modules\Automations\Domain\Factories;
use App\Core\Contracts\AutomationAddOn\Factories\AutomationAddOnCollectionFactoryInterface;
use Modules\Automations\Domain\Entities\AutomationsLoadAutomationAddOnCollection;

/**
 * Class AutomationsLoadAutomationAddOnCollectionFactory
 * @package Modules\Automations
 */
class AutomationsLoadAutomationAddOnCollectionFactory implements AutomationAddOnCollectionFactoryInterface
{
    /**
     * @param iterable $collection Raw dataset (e.g. array, collection, query result)
     * @return AutomationsLoadAutomationAddOnCollection
     */
    static function create(iterable $collection): AutomationsLoadAutomationAddOnCollection
    {
        return new AutomationsLoadAutomationAddOnCollection( 
            $collection->map(
                [AutomationsLoadAutomationAddOnEntityFactory::class, 'create'],
            ) 
        );
    }
}

