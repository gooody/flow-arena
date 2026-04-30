<?php

namespace Modules\UserGroups\Domain\Factories;
use App\Core\Contracts\Server\Factories\ServerCollectionFactoryInterface;
use Modules\UserGroups\Domain\Entities\UserGroupsAvailableServersCollection;

/**
 * Class UserGroupsAvailableServersCollectionFactory
 * @package Modules\UserGroups
 */
class UserGroupsAvailableServersCollectionFactory implements ServerCollectionFactoryInterface
{
    /**
     * @param iterable $collection Raw dataset (e.g. array, collection, query result)
     * @return UserGroupsAvailableServersCollection
     */
    static function create(iterable $collection): UserGroupsAvailableServersCollection
    {
        return new UserGroupsAvailableServersCollection( 
            $collection->map(
                [UserGroupsAvailableServersEntityFactory::class, 'create'],
            ) 
        );
    }
}
