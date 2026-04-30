<?php

namespace Modules\UserGroups\Domain\Factories;
use App\Core\Contracts\UserGroupPermission\Factories\UserGroupPermissionEntityFactoryInterface;
use Modules\UserGroups\Domain\Entities\UserGroupsLoadUserGroupPermissionEntity;

/**
 * Class UserGroupsLoadUserGroupPermissionEntity
 * @package Modules\UserGroups
 */
class UserGroupsLoadUserGroupPermissionEntityFactory implements UserGroupPermissionEntityFactoryInterface
{
    /**
     * @param object $entity
     * @return UserGroupsLoadUserGroupPermissionEntity
     */
    static function create($entity): UserGroupsLoadUserGroupPermissionEntity
    {
        return new UserGroupsLoadUserGroupPermissionEntity(
            $entity->permission,
         );
    }
}

