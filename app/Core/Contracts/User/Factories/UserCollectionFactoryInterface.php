<?php

namespace App\Core\Contracts\User\Factories;
use App\Core\Contracts\User\Entities\UserCollectionInterface;

/**
 * Factory contract for creating collections of User entities.
 */
interface UserCollectionFactoryInterface 
{
    static function create(iterable $collection) :UserCollectionInterface;
}
