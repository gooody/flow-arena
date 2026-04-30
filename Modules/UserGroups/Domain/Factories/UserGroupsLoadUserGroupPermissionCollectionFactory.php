<?php

namespace Modules\UserGroups\Domain\Factories;

use App\Core\Contracts\UserGroupPermission\Factories\UserGroupPermissionCollectionFactoryInterface;
use Modules\UserGroups\Domain\Entities\UserGroupsLoadUserGroupPermissionCollection;

/**
 * Class UserGroupsLoadUserGroupPermissionCollectionFactory
 * @package Modules\UserGroups
 */
class UserGroupsLoadUserGroupPermissionCollectionFactory implements UserGroupPermissionCollectionFactoryInterface
{
    /**
     * @param iterable $collection Raw dataset (e.g. array, collection, query result)
     * @return UserGroupsLoadUserGroupPermissionCollection
     */
    public static function create(iterable $collection): UserGroupsLoadUserGroupPermissionCollection
    {
        return new UserGroupsLoadUserGroupPermissionCollection(
            $collection->map(
                [UserGroupsLoadUserGroupPermissionEntityFactory::class, 'create'],
            )
        );
    }
}
