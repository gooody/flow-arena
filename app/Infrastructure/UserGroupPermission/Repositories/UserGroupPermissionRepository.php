<?php

namespace App\Infrastructure\UserGroupPermission\Repositories;

use App\Infrastructure\UserGroupPermission\Contracts\UserGroupPermissionInterface;
use App\Core\Models\UserGroupPermission;
use App\Core\Contracts\UserGroupPermission\Entities\UserGroupPermissionEntityInterface;
use App\Core\Contracts\UserGroupPermission\Entities\UserGroupPermissionCollectionInterface;

/**
 * Repository implementation for UserGroupPermission data access.
 *
 * Handles interaction with the persistence layer (e.g. Eloquent models)
 * and returns domain-level entities via factories.
 *
 * Acts as a bridge between infrastructure and domain layers.
 */
class UserGroupPermissionRepository implements UserGroupPermissionInterface
{
    public function deleteByUserGroup(int $userGroupId):void
    {
        UserGroupPermission::where(UserGroupPermission::TABLE_FIELD_USER_GROUP_ID, $userGroupId)
                                ->delete();
    }

    public function addRelations(array $relations):void
    {
        $preparedRelations = array_map(function(UserGroupPermissionEntityInterface $item) {
            return [
                UserGroupPermission::TABLE_FIELD_USER_GROUP_ID => $item->getUserGroupId(),
                UserGroupPermission::TABLE_FIELD_PERMISSION => $item->getPermission(),
            ];
        }, $relations);

        if (count($preparedRelations)) {
            UserGroupPermission::insert($preparedRelations);
        }
    }

}
