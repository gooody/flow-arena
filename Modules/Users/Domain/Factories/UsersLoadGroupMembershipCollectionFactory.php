<?php

namespace Modules\Users\Domain\Factories;
use App\Core\Contracts\UserGroupMembership\Factories\UserGroupMembershipCollectionFactoryInterface;
use Modules\Users\Domain\Entities\UsersLoadGroupMembershipCollection;

/**
 * Class UsersLoadGroupMembershipCollectionFactory
 * @package Modules\Users
 * 
 */
class UsersLoadGroupMembershipCollectionFactory implements UserGroupMembershipCollectionFactoryInterface
{
    /**
     * @param iterable $collection Raw dataset (e.g. array, collection, query result)
     * @return UsersLoadGroupMembershipCollection
     */
    static function create(iterable $collection): UsersLoadGroupMembershipCollection
    {
        return new UsersLoadGroupMembershipCollection( 
            $collection->map(
                [UsersLoadGroupMembershipEntityFactory::class, 'create'],
            ) 
        );
    }
}
