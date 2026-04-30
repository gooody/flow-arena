<?php

namespace Modules\Users\Domain\Factories;

use App\Core\Contracts\UserGroup\Factories\UserGroupCollectionFactoryInterface;
use Modules\Users\Domain\Entities\UsersAccessGroupsCollection;

/**
 * Class UsersAccessGroupsCollectionFactory
 * @package Modules\Users
 */
class UsersAccessGroupsCollectionFactory implements UserGroupCollectionFactoryInterface
{
    /**
     * Creates a UsersAccessGroupsCollection from a dataset.
     * @param iterable $collection Raw dataset (e.g. array, collection, query result)
     * @return UsersAccessGroupsCollection
     */
    static function create(iterable $collection): UsersAccessGroupsCollection
    {
        return new UsersAccessGroupsCollection(
            $collection->map(
                [UsersAccessGroupsEntityFactory::class, 'create'],
            )
        );
    }
}
