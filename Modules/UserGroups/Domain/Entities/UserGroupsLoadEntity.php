<?php

namespace Modules\UserGroups\Domain\Entities;
use App\Core\Contracts\UserGroup\Entities\UserGroupEntityInterface;
use Modules\UserGroups\Domain\Entities\UserGroupsLoadUserGroupPermissionCollection;
use Modules\UserGroups\Domain\Entities\UserGroupsLoadUserGroupAddonCollection;

/**
 * Class UserGroupsLoadEntity
 * @package Modules\UserGroups
 * @property  int $id
 * @property  string $title
 * @property  int $active
 * @property  string|null $createdAt
 * @property  UserGroupsLoadUserGroupPermissionCollection $permissions
 * @property  UserGroupsLoadUserGroupAddonCollection $availableAddOns
 */
class UserGroupsLoadEntity implements UserGroupEntityInterface
{
    function __construct(
        private int $id,
        private string $title,
        private int $active,
        private string|null $createdAt,
        private UserGroupsLoadUserGroupPermissionCollection $permissions,
        private UserGroupsLoadUserGroupAddonCollection $availableAddOns      
    )
    {}

    /**
     * Getter for $id 
     * @return int
     */
    public function getId(): int 
	{
        return $this->id;
    }

    /**
     * Getter for $title 
     * @return string
     */
    public function getTitle(): string 
	{
        return $this->title;
    }

    /**
     * Getter for $active 
     * @return int
     */
    public function getActive(): int 
	{
        return $this->active;
    }

    /**
     * Getter for $createdAt 
     * @return string|null
     */
    public function getCreatedAt(): string|null
	{
        return $this->createdAt;
    }

    /**
     * Getter for $permissions 
     * @return UserGroupsLoadUserGroupPermissionCollection
     */
    public function getPermissions(): UserGroupsLoadUserGroupPermissionCollection 
	{
        return $this->permissions;
    }

    /**
     * Getter for $availableAddOns 
     * @return UserGroupsLoadUserGroupAddonCollection
     */
    public function getAvailableAddOns(): UserGroupsLoadUserGroupAddonCollection
	{
        return $this->availableAddOns;
    }
}
