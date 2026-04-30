<?php

namespace Modules\Users\Domain\Factories;
use App\Core\Contracts\UserGroup\Factories\UserGroupEntityFactoryInterface;
use Modules\Users\Domain\Entities\UsersAccessGroupsEntity;

/**
 * Class UsersAccessGroupsEntityFactory
 * @package Modules\Users
 */
class UsersAccessGroupsEntityFactory implements UserGroupEntityFactoryInterface
{
    /**
     * Creates a UsersAccessGroupsEntity from raw or core-level data.
     * @property  $entity
     * @return UsersAccessGroupsEntity
     */
    static function create($entity): UsersAccessGroupsEntity
    {
        return new UsersAccessGroupsEntity(
            $entity->id,
            $entity->title,
         );
    }
}

