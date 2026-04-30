<?php

namespace Modules\Users\Domain\Factories;
use App\Core\Contracts\User\Factories\UserEntityFactoryInterface;
use Modules\Users\Domain\Entities\UsersSaveEntity;

/**
 * Class UsersSaveEntityFactory
 * @package Modules\Users
 */
class UsersSaveEntityFactory implements UserEntityFactoryInterface
{
    /**
     * @param object $entity
     * @return UsersSaveEntity
     */
    static function create($entity): UsersSaveEntity
    {
        return new UsersSaveEntity(
            $entity->id,
            $entity->name,
            $entity->last_name,
            $entity->active,
            $entity->password
        );
    }
}

