<?php

namespace App\Core\Contracts\UserGroupPermission\Factories;
use App\Core\Contracts\UserGroupPermission\Entities\UserGroupPermissionCollectionInterface;

/**
 * Factory contract for creating collections of UserGroupPermission entities.
 */
interface UserGroupPermissionCollectionFactoryInterface 
{
    static function create(iterable $collection) :UserGroupPermissionCollectionInterface;
}
