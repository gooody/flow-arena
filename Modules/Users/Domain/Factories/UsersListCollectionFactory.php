<?php

namespace Modules\Users\Domain\Factories;
use App\Core\Contracts\User\Factories\UserCollectionFactoryInterface;
use Modules\Users\Domain\Entities\UsersListCollection;

/**
 * Class UsersListCollectionFactory
 * @package Modules\Users
 * 
 */
class UsersListCollectionFactory implements UserCollectionFactoryInterface
{
    /**
     * @param iterable $collection Raw dataset (e.g. array, collection, query result)
     * @return UsersListCollection
     */
    static function create(iterable $collection): UsersListCollection
    {
        return new UsersListCollection( 
            $collection->map(
                [UsersListEntityFactory::class, 'create'],
            ) 
        );
    }
}
