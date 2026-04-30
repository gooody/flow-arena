<?php

namespace Modules\UserGroups\Domain\Entities;
use App\Core\Contracts\UserGroupPermission\Entities\UserGroupPermissionEntityInterface;

/**
 * Class UserGroupsLoadUserGroupPermissionEntity
 * @package Modules\UserGroups
 * @property string $permission
 */
class UserGroupsLoadUserGroupPermissionEntity implements UserGroupPermissionEntityInterface
{
    function __construct(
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

}
