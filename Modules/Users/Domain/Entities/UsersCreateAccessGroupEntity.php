<?php

namespace Modules\Users\Domain\Entities;
use App\Core\Contracts\UserGroupMembership\Entities\UserGroupMembershipEntityInterface;

/**
 * Class UsersCreateAccessGroupEntity
 * @package Modules\Users
 */
class UsersCreateAccessGroupEntity implements UserGroupMembershipEntityInterface
{
    function __construct(
        private int $userId,
        private int $groupId,
    )
    {}

    /**
     * Getter for $groupId 
     * @return int
     */
    public function getGroupId(): int 
	{
        return $this->groupId;
    }

    /**
     * Setter for $groupId 
     * @return self
     */
    public function setGroupId(int $groupId): self
	{
        $this->groupId = $groupId;
        return $this;
    }

    /**
     * Getter for $userId 
     * @return int
     */
    public function getUserId(): int 
	{
        return $this->userId;
    }

    /**
     * Setter for $userId 
     * @return self
     */
    public function setUserId(int $userId): self
	{
        $this->userId = $userId;
        return $this;
    }

    
}

