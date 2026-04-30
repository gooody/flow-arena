<?php

namespace Modules\Users\Domain\Entities;
use App\Core\Contracts\UserGroupMembership\Entities\UserGroupMembershipEntityInterface;

/**
 * Class UsersLoadGroupMembershipEntity
 * @package Modules\Users
 * @property  int $userGroupId
 * 
 */
class UsersLoadGroupMembershipEntity implements UserGroupMembershipEntityInterface
{
    function __construct(
        private int $userGroupId      
    )
    {}

    /**
     * Getter for $userGroupId 
     * @return int
     */
    public function getUserGroupId(): int 
	{
        return $this->userGroupId;
    }

}
