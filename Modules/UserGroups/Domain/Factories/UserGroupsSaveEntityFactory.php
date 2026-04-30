<?php

namespace Modules\UserGroups\Domain\Factories;
use App\Core\Contracts\UserGroup\Factories\UserGroupEntityFactoryInterface;
use Modules\UserGroups\Domain\Entities\UserGroupsSaveEntity;

/**
 * Class UserGroupsSaveEntityFactory
 * @package Modules\UserGroups
 */
class UserGroupsSaveEntityFactory implements UserGroupEntityFactoryInterface
{
    /**
     * Creates a UserGroupsSaveEntity from raw or core-level data.
     * @param object $entity
     * @return UserGroupsSaveEntity
     */
    static function create($entity): UserGroupsSaveEntity
    {
        return new UserGroupsSaveEntity(
            $entity->id,
            $entity->active,
            $entity->title,
         );
    }
}

