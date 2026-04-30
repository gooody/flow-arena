<?php

namespace App\Infrastructure\UserGroupMembership\Repositories;

use App\Infrastructure\UserGroupMembership\Contracts\UserGroupMembershipInterface;
use App\Core\Models\UserGroupMembership;
use App\Core\Contracts\UserGroupMembership\Entities\UserGroupMembershipEntityInterface;
use App\Core\Contracts\UserGroupMembership\Entities\UserGroupMembershipCollectionInterface;

/**
 * Repository implementation for UserGroupMembership data access.
 *
 * Handles interaction with the persistence layer (e.g. Eloquent models)
 * and returns domain-level entities via factories.
 *
 * Acts as a bridge between infrastructure and domain layers.
 */
class UserGroupMembershipRepository implements UserGroupMembershipInterface
{
    function load(int $id, string $entityClass) : UserGroupMembershipEntityInterface
    {
        return $entityClass::create(
            UserGroupMembership::find($id)
        );
    }

    function list(string $collectionClass) : UserGroupMembershipCollectionInterface
    {
        return $collectionClass::create(
            UserGroupMembership::all()
        );
    }
    
    function clearByUserId(int $id ) :void
    {
        UserGroupMembership::where(
            UserGroupMembership::TABLE_FIELD_USER_ID, $id
        )->delete();
    }
    
    function create(UserGroupMembershipEntityInterface $userGroupMembershipEntity) :void
    {
        $userGroupMembership = new UserGroupMembership();
        $userGroupMembership->user_id = $userGroupMembershipEntity->getUserId();
        $userGroupMembership->user_group_id = $userGroupMembershipEntity->getGroupId();
        $userGroupMembership->save();
    }

}
