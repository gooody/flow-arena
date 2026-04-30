<?php

namespace App\Infrastructure\UserGroupMembership\Contracts;

use App\Core\Models\UserGroupMembership;
use App\Core\Contracts\UserGroupMembership\Entities\UserGroupMembershipEntityInterface;
use App\Core\Contracts\UserGroupMembership\Entities\UserGroupMembershipCollectionInterface;

/**
 * Infrastructure contract for accessing UserGroupMembership data.
 *
 * Defines methods for retrieving and persisting UserGroupMembership relations
 * from the data source (e.g. database, external API).
 *
 * Implemented by repositories.
 */
interface UserGroupMembershipInterface 
{
    function list(string $resultClass) : UserGroupMembershipCollectionInterface;

    function load(int $id, string $resultClass) : UserGroupMembershipEntityInterface;

    function clearByUserId(int $id ) :void;
    
    function create(UserGroupMembershipEntityInterface $userGroupMembershipEntity) :void;
}
