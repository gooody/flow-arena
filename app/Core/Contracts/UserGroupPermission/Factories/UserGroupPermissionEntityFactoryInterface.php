<?php

namespace App\Core\Contracts\UserGroupPermission\Factories;
use App\Core\Contracts\UserGroupPermission\Entities\UserGroupPermissionEntityInterface;

/**
 * Factory contract for creating UserGroupPermissionEntity instances.
 */
interface UserGroupPermissionEntityFactoryInterface 
{
    static function create($entity):UserGroupPermissionEntityInterface;
}
