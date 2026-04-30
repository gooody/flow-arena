<?php

namespace App\Core\Contracts\AddOn\Factories;
use App\Core\Contracts\AddOn\Entities\AddOnCollectionInterface;

/**
 * Factory contract for creating collections of AddOn entities.
 */
interface AddOnCollectionFactoryInterface 
{
    static function create(iterable $collection) : AddOnCollectionInterface;
}
