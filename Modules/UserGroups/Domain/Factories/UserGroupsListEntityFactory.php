<?php

namespace Modules\UserGroups\Domain\Factories;
use App\Core\Contracts\UserGroup\Factories\UserGroupEntityFactoryInterface;
use Modules\UserGroups\Domain\Entities\UserGroupsListEntity;

/**
 * Class UserGroupsListEntityFactory
 * @package Modules\UserGroups
 */
class UserGroupsListEntityFactory implements UserGroupEntityFactoryInterface
{
    /**
     * @param object $entity
     * @return UserGroupsListEntity
     */
    static function create($entity): UserGroupsListEntity
    {
        return new UserGroupsListEntity(
            $entity->id,
            $entity->title,
        );
    }
}

