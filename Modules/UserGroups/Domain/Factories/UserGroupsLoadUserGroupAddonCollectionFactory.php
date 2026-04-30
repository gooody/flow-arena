<?php

namespace Modules\UserGroups\Domain\Factories;
use App\Core\Contracts\UserGroupAddOn\Factories\UserGroupAddOnCollectionFactoryInterface;
use Modules\UserGroups\Domain\Entities\UserGroupsLoadUserGroupAddonCollection;

/**
 * Class UserGroupsLoadUserGroupAddonCollectionFactory
 * @package Modules\UserGroups
 * 
 */
class UserGroupsLoadUserGroupAddonCollectionFactory implements UserGroupAddOnCollectionFactoryInterface
{
    /**
     * @param iterable $collection Raw dataset (e.g. array, collection, query result)
     * @return UserGroupsLoadUserGroupAddonCollection
     */
    static function create(iterable $collection): UserGroupsLoadUserGroupAddonCollection
    {
        return new UserGroupsLoadUserGroupAddonCollection( 
            $collection->map(
                [UserGroupsLoadUserGroupAddonEntityFactory::class, 'create'],
            ) 
        );
    }
}
