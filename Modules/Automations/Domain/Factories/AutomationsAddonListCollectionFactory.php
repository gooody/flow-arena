<?php

namespace Modules\Automations\Domain\Factories;
use App\Core\Contracts\AddOn\Factories\AddOnCollectionFactoryInterface;
use Modules\Automations\Domain\Entities\AutomationsAddonListCollection;

/**
 * Class AutomationsAddonListCollectionFactory
 * @package Modules\Automations
 */
class AutomationsAddonListCollectionFactory implements AddOnCollectionFactoryInterface
{
    /**
     * @param iterable $collection Raw dataset (e.g. array, collection, query result)
     * @return AutomationsAddonListCollection
     */
    static function create(iterable $collection): AutomationsAddonListCollection
    {
        return new AutomationsAddonListCollection( 
            $collection->map(
                [AutomationsAddonListEntityFactory::class, 'create'],
            ) 
        );
    }
}
