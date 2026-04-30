<?php

namespace Modules\UserGroups\Domain\Factories;
use App\Core\Contracts\AddOn\Factories\AddOnCollectionFactoryInterface;
use Modules\UserGroups\Domain\Entities\UserGroupsAvailableAddOnsCollection;

/**
 * Class UserGroupsAvailableAddOnsCollectionFactory
 * @package Modules\UserGroups
 */
class UserGroupsAvailableAddOnsCollectionFactory implements AddOnCollectionFactoryInterface
{
    /**
     * @param iterable $collection Raw dataset (e.g. array, collection, query result)
     * @return UserGroupsAvailableAddOnsCollection
     */
    static function create(iterable $collection): UserGroupsAvailableAddOnsCollection
    {
        return new UserGroupsAvailableAddOnsCollection( 
            $collection->map(
                [UserGroupsAvailableAddOnsEntityFactory::class, 'create'],
            ) 
        );
    }
}
