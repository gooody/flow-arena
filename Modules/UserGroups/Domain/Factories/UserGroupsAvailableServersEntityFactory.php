<?php

namespace Modules\UserGroups\Domain\Factories;
use App\Core\Contracts\Server\Factories\ServerEntityFactoryInterface;
use Modules\UserGroups\Domain\Entities\UserGroupsAvailableServersEntity;

/**
 * Class UserGroupsAvailableServersEntityFactory
 * @package Modules\UserGroups
 */
class UserGroupsAvailableServersEntityFactory implements ServerEntityFactoryInterface
{
    /**
     * @param $entity
     * @return UserGroupsAvailableServersEntity
     */
    static function create($entity): UserGroupsAvailableServersEntity
    {
        return new UserGroupsAvailableServersEntity(
            $entity->id,
            $entity->title,
        );
    }
}

