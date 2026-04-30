<?php

namespace App\Core\Contracts\User\Factories;
use App\Core\Contracts\User\Entities\UserEntityInterface;

/**
 * Factory contract for creating UserEntity instances.
 */
interface UserEntityFactoryInterface 
{
    static function create($entity): UserEntityInterface;
}
