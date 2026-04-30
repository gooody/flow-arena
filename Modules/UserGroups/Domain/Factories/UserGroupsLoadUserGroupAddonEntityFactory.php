<?php

namespace Modules\UserGroups\Domain\Factories;
use App\Core\Contracts\UserGroupAddOn\Factories\UserGroupAddOnEntityFactoryInterface;
use Modules\UserGroups\Domain\Entities\UserGroupsLoadUserGroupAddonEntity;

/**
 * Class UserGroupsLoadUserGroupAddonEntityFactory
 * @package Modules\UserGroups
 */
class UserGroupsLoadUserGroupAddonEntityFactory implements UserGroupAddOnEntityFactoryInterface
{
    /**
     * @param $entity
     * @return UserGroupsLoadUserGroupAddonEntity
     */
    static function create($entity): UserGroupsLoadUserGroupAddonEntity
    {
        return new UserGroupsLoadUserGroupAddonEntity(
            $entity->add_on_id,
         );
    }
}

