<?php

namespace App\Core\Contracts\UserGroupAddOn\Factories;
use App\Core\Contracts\UserGroupAddOn\Entities\UserGroupAddOnCollectionInterface;

/**
 * Factory contract for creating collections of UserGroupAddOn entities.
 */
interface UserGroupAddOnCollectionFactoryInterface 
{
    static function create(iterable $collection) :UserGroupAddOnCollectionInterface;
}
