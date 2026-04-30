<?php

namespace Modules\AddOns\Domain\Factories;
use App\Core\Contracts\AddOn\Factories\AddOnCollectionFactoryInterface;
use Modules\AddOns\Domain\Entities\AddOnsListCollection;

/**
 * Class AddOnsListCollectionFactory
 * @package Modules\AddOns
 * 
 */
class AddOnsListCollectionFactory implements AddOnCollectionFactoryInterface
{
    /**
     * Creates a AddOnsListCollection from a dataset.
     * @param iterable $collection Raw dataset (e.g. array, collection, query result)
     * @return AddOnsListCollection
     */
    static function create(iterable $collection): AddOnsListCollection
    {
        return new AddOnsListCollection( 
            $collection->map(
                [AddOnsListEntityFactory::class, 'create'],
            ) 
        );
    }
}
