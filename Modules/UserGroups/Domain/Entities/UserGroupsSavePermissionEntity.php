<?php

namespace Modules\UserGroups\Domain\Entities;
use App\Core\Contracts\UserGroupPermission\Entities\UserGroupPermissionEntityInterface;

/**
 * Class UserGroupsSavePermissionEntity
 * @package Modules\UserGroups
 * @property string $permission
 * @property int $userGroupId
 */
class UserGroupsSavePermissionEntity implements UserGroupPermissionEntityInterface
{
    function __construct(
        private int $userGroupId,
        private string $permission
    )
    {}

    /**
     * Getter for $permission 
     * @return string
     */
    public function getPermission(): string 
	{
        return $this->permission;
    }

    /**
     * Getter for $userGroupId 
     * @return int
     */
    public function getUserGroupId(): int 
	{
        return $this->userGroupId;
    }

}
