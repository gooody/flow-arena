<?php

namespace Modules\UserGroups\Domain\Entities;
use App\Core\Contracts\UserGroupPermission\Entities\UserGroupPermissionEntityInterface;

/**
 * Class UserGroupsCreatePermissionEntity
 * @package Modules\UserGroups
 * @property  int $userGroupId
 * @property  string $permission
 */
class UserGroupsCreatePermissionEntity implements UserGroupPermissionEntityInterface
{
    function __construct(
        private int $userGroupId,
        private string $permission      
    )
    {}

    /**
     * Getter for $userGroupId 
     * @return int
     */
    public function getUserGroupId():int 
	{
        return $this->userGroupId;
    }

    /**
     * Setter for $userGroupId 
     * @return self
     */
    public function setUserGroupId(int $userGroupId):self
	{
        $this->userGroupId = $userGroupId;
        return $this;
    }

    /**
     * Getter for $permission 
     * @return string
     */
    public function getPermission():string 
	{
        return $this->permission;
    }

    /**
     * Setter for $permission 
     * @return self
     */
    public function setPermission(string $permission):self
	{
        $this->permission = $permission;
        return $this;
    }
}

