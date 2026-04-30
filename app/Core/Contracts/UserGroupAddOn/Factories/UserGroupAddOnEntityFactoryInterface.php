<?php

namespace App\Core\Contracts\UserGroupAddOn\Factories;
use App\Core\Contracts\UserGroupAddOn\Entities\UserGroupAddOnEntityInterface;

/**
 * Factory contract for creating UserGroupAddOnEntity instances.
 */
interface UserGroupAddOnEntityFactoryInterface 
{
    static function create($entity):UserGroupAddOnEntityInterface;
}
