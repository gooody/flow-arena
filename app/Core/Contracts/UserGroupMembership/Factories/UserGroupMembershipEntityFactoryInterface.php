<?php

namespace App\Core\Contracts\UserGroupMembership\Factories;
use App\Core\Contracts\UserGroupMembership\Entities\UserGroupMembershipEntityInterface;

/**
 * Factory contract for creating UserGroupMembershipEntity instances.
 */
interface UserGroupMembershipEntityFactoryInterface 
{
    static function create($entity): UserGroupMembershipEntityInterface;
}
