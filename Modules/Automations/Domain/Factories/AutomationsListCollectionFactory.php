<?php

namespace Modules\Automations\Domain\Factories;
use App\Core\Contracts\Automation\Factories\AutomationCollectionFactoryInterface;
use Modules\Automations\Domain\Entities\AutomationsListCollection;

/**
 * Class AutomationsListCollectionFactory
 * @package Modules\Automations
 */
class AutomationsListCollectionFactory implements AutomationCollectionFactoryInterface
{
    /**
     * @param iterable $collection Raw dataset (e.g. array, collection, query result)
     * @return AutomationsListCollection
     */
    static function create(iterable $collection): AutomationsListCollection
    {
        return new AutomationsListCollection( 
            $collection->map(
                [AutomationsListEntityFactory::class, 'create'],
            ) 
        );
    }
}
