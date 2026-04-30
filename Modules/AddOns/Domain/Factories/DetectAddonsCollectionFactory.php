<?php

namespace Modules\AddOns\Domain\Factories;
use App\Core\Contracts\AddOn\Factories\AddOnCollectionFactoryInterface;
use Modules\AddOns\Domain\Entities\DetectAddonsCollection;

/**
 * Class DetectAddonsCollectionFactory
 * @package Modules\AddOns
 */
class DetectAddonsCollectionFactory implements AddOnCollectionFactoryInterface
{
    /**
     * @param iterable $collection Raw dataset (e.g. array, collection, query result)
     * @return DetectAddonsCollection
     */
    static function create(iterable $collection): DetectAddonsCollection
    {
        return new DetectAddonsCollection( 
            $collection->map(
                [DetectAddonsEntityFactory::class, 'create'],
            ) 
        );
    }
}
