<?php

namespace Modules\UserGroups\Domain\Factories;
use App\Core\Contracts\UserGroup\Factories\UserGroupEntityFactoryInterface;
use Modules\UserGroups\Domain\Entities\UserGroupsLoadEntity;
use Modules\UserGroups\Domain\Factories\UserGroupsLoadUserGroupPermissionCollectionFactory;
use Modules\UserGroups\Domain\Factories\UserGroupsLoadUserGroupAddonCollectionFactory;

/**
 * Class UserGroupsLoadFactory
 * @package Modules\UserGroups
 */
class UserGroupsLoadFactory implements UserGroupEntityFactoryInterface
{
    /**
     * @param $entity
     * @return UserGroupsLoadEntity
     */
    static function create($entity): UserGroupsLoadEntity
    {
        return new UserGroupsLoadEntity(
            $entity->id,
            $entity->title,
            $entity->active,
            $entity->created_at,
            UserGroupsLoadUserGroupPermissionCollectionFactory::create( $entity->userGroupPermission ),
            UserGroupsLoadUserGroupAddonCollectionFactory::create( $entity->userGroupAddOn )
        );
    }
}
