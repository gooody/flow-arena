<?php

namespace App\Infrastructure\UserGroupPermission\Contracts;

use App\Core\Models\UserGroupPermission;
use App\Core\Contracts\UserGroupPermission\Entities\UserGroupPermissionEntityInterface;
use App\Core\Contracts\UserGroupPermission\Entities\UserGroupPermissionCollectionInterface;

/**
 * Infrastructure contract for accessing UserGroupPermission data.
 *
 * Defines methods for retrieving and persisting UserGroupPermission relations
 * from the data source (e.g. database, external API).
 *
 * Implemented by repositories.
 */
interface UserGroupPermissionInterface 
{
    public function deleteByUserGroup(int $userGroupId):void;

    public function addRelations(array $relations):void;

}
