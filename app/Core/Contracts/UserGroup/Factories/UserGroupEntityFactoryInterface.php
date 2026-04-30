<?php

namespace App\Core\Contracts\UserGroup\Factories;
use App\Core\Contracts\UserGroup\Entities\UserGroupEntityInterface;

/**
 * Factory contract for creating UserGroupEntity instances.
 */
interface UserGroupEntityFactoryInterface 
{
    static function create($entity):UserGroupEntityInterface;
}
