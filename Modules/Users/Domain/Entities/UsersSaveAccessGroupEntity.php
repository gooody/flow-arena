<?php

namespace Modules\Users\Domain\Entities;
use App\Core\Contracts\UserGroupMembership\Entities\UserGroupMembershipEntityInterface;

/**
 * Class UsersSaveAccessGroupEntity
 * @package Modules\Users
 * @property  int $userId
 * @property  int $groupId
 */
class UsersSaveAccessGroupEntity implements UserGroupMembershipEntityInterface
{
    function __construct(
        private int $userId,
        private int $groupId
    )
    {}

    /**
     * Getter for $userId 
     * @return int
     */
    public function getUserId(): int 
	{
        return $this->userId;
    }

    /**
     * Getter for $groupId 
     * @return int
     */
    public function getGroupId(): int 
	{
        return $this->groupId;
    }
}
