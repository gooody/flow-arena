<?php

namespace Modules\Users\Domain\Factories;
use App\Core\Contracts\User\Factories\UserEntityFactoryInterface;
use Modules\Users\Domain\Entities\UsersListEntity;

/**
 * Class UsersListEntityFactory
 * @package Modules\Users
 */
class UsersListEntityFactory implements UserEntityFactoryInterface
{
    /**
     * @property  $entity
     * @return UsersListEntity
     */
    static function create($entity): UsersListEntity
    {
        return new UsersListEntity(
            $entity->id,
            $entity->name,
            $entity->last_name,
            $entity->email
        );
    }
}

