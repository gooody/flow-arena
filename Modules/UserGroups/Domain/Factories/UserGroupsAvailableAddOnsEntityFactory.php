<?php

namespace Modules\UserGroups\Domain\Factories;
use App\Core\Contracts\AddOn\Factories\AddOnEntityFactoryInterface;
use Modules\UserGroups\Domain\Entities\UserGroupsAvailableAddOnsEntity;

/**
 * Class UserGroupsAvailableAddOnsEntityFactory
 * @package Modules\UserGroups
 */
class UserGroupsAvailableAddOnsEntityFactory implements AddOnEntityFactoryInterface
{
    /**
     * @param $entity
     * @return UserGroupsAvailableAddOnsEntity
     */
    static function create($entity): UserGroupsAvailableAddOnsEntity
    {
        return new UserGroupsAvailableAddOnsEntity(
            $entity->id,
            $entity->title,
        );
    }
}

