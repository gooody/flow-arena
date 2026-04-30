<?php

namespace Modules\Automations\Domain\Factories;
use App\Core\Contracts\AutomationAddOnOption\Factories\AutomationAddOnOptionCollectionFactoryInterface;
use Modules\Automations\Domain\Entities\AutomationsLoadAutomationAddOnOptionsCollection;

/**
 * Class AutomationsLoadAutomationAddOnOptionsCollectionFactory
 * @package Modules\Automations
 * 
 */
class AutomationsLoadAutomationAddOnOptionsCollectionFactory implements AutomationAddOnOptionCollectionFactoryInterface
{
    /**
     * @param iterable $collection Raw dataset (e.g. array, collection, query result)
     * @return AutomationsLoadAutomationAddOnOptionsCollection
     */
    static function create(iterable $collection): AutomationsLoadAutomationAddOnOptionsCollection
    {
        return new AutomationsLoadAutomationAddOnOptionsCollection( 
            $collection->map(
                [AutomationsLoadAutomationAddOnOptionsEntityFactory::class, 'create'],
            ) 
        );
    }
}
