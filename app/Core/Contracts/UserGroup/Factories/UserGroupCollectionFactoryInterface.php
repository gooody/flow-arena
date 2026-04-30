<?php

namespace App\Core\Contracts\UserGroup\Factories;
use App\Core\Contracts\UserGroup\Entities\UserGroupCollectionInterface;

/**
 * Factory contract for creating collections of UserGroup entities.
 */
interface UserGroupCollectionFactoryInterface 
{
    static function create(iterable $collection) : UserGroupCollectionInterface;
}
