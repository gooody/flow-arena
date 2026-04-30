<?php

namespace Modules\Automations\Domain\Factories;
use App\Core\Contracts\AutomationExpansionPoint\Factories\AutomationExpansionPointCollectionFactoryInterface;
use Modules\Automations\Domain\Entities\AutomationsLoadAutomationExpansionPointCollection;

/**
 * Class AutomationsLoadAutomationExpansionPointCollectionFactory
 * @package Modules\Automations
 * 
 */
class AutomationsLoadAutomationExpansionPointCollectionFactory implements AutomationExpansionPointCollectionFactoryInterface
{
    /**
     * @param iterable $collection Raw dataset (e.g. array, collection, query result)
     * @return AutomationsLoadAutomationExpansionPointCollection
     */
    static function create(iterable $collection): AutomationsLoadAutomationExpansionPointCollection
    {
        return new AutomationsLoadAutomationExpansionPointCollection( 
            $collection->map(
                [AutomationsLoadAutomationExpansionPointEntityFactory::class, 'create'],
            ) 
        );
    }
}
