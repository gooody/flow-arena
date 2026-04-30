<?php

namespace Modules\UserGroups\Domain\Entities;
use App\Core\Contracts\UserGroupAddOn\Entities\UserGroupAddOnEntityInterface;

/**
 * Class UserGroupsCreateAddonEntity
 * @package Modules\UserGroups
 * @property  int $userGroupId
 * @property  int $addOnId
 */
class UserGroupsCreateAddonEntity implements UserGroupAddOnEntityInterface
{
    function __construct(
        private int $userGroupId,
        private int $addOnId      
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

    /**
     * Setter for $userGroupId 
     * @return self
     */
    public function setUserGroupId(int $userGroupId): self
	{
        $this->userGroupId = $userGroupId;
        return $this;
    }

    /**
     * Getter for $addOnId 
     * @return int
     */
    public function getAddOnId(): int 
	{
        return $this->addOnId;
    }

    /**
     * Setter for $addOnId 
     * @return self
     */
    public function setAddOnId(int $addOnId): self
	{
        $this->addOnId = $addOnId;
        return $this;
    }
}

