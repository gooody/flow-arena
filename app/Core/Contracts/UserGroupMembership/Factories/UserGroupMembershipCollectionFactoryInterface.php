<?php

namespace App\Core\Contracts\UserGroupMembership\Factories;
use App\Core\Contracts\UserGroupMembership\Entities\UserGroupMembershipCollectionInterface;

/**
 * Factory contract for creating collections of UserGroupMembership entities.
 */
interface UserGroupMembershipCollectionFactoryInterface 
{
    static function create(iterable $collection) :UserGroupMembershipCollectionInterface;
}
