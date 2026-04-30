<?php

namespace Modules\UserGroups\Domain\Factories;
use App\Core\Contracts\UserGroup\Factories\UserGroupCollectionFactoryInterface;
use Modules\UserGroups\Domain\Entities\UserGroupsListCollection;

/**
 * Class UserGroupsListCollectionFactory
 * @package Modules\UserGroups
 */
class UserGroupsListCollectionFactory implements UserGroupCollectionFactoryInterface
{
    /**
     * @param iterable $collection Raw dataset (e.g. array, collection, query result)
     * @return UserGroupsListCollection
     */
    static function create(iterable $collection): UserGroupsListCollection
    {
        return new UserGroupsListCollection( 
            $collection->map(
                [UserGroupsListEntityFactory::class, 'create'],
            ) 
        );
    }
}
