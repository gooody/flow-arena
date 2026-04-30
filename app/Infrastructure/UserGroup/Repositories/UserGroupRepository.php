<?php

namespace App\Infrastructure\UserGroup\Repositories;

use App\Infrastructure\UserGroup\Contracts\UserGroupInterface;
use App\Core\Models\UserGroup;
use App\Core\Contracts\UserGroup\Entities\UserGroupEntityInterface;
use App\Core\Contracts\UserGroup\Entities\UserGroupCollectionInterface;


/**
 * Repository implementation for UserGroup data access.
 *
 * Handles interaction with the persistence layer (e.g. Eloquent models)
 * and returns domain-level entities via factories.
 *
 * Acts as a bridge between infrastructure and domain layers.
 */
class UserGroupRepository implements UserGroupInterface
{
    public function load(int $id, string $entityClass): UserGroupEntityInterface
    {
        return $entityClass::create(
            //UserGroup::with(['userGroupPermission', 'userGroupAddOn'])->find($id)
            UserGroup::find($id)
        );
    }

    public function list(string $collectionClass): UserGroupCollectionInterface
    {
        return $collectionClass::create(
            UserGroup::all()
        );
    }

    public function save(UserGroupEntityInterface $userGroupEntity): void
    {
        UserGroup::where( UserGroup::TABLE_FIELD_ID, $userGroupEntity->getId() )
            ->update([
                UserGroup::TABLE_FIELD_ACTIVE => $userGroupEntity->getActive(),
                UserGroup::TABLE_FIELD_TITLE => $userGroupEntity->getTitle(),
            ]);
    }

    public function create(UserGroupEntityInterface $userGroupEntity): void
    {
        $userGroup = UserGroup::create([
                UserGroup::TABLE_FIELD_ACTIVE => $userGroupEntity->getActive(),
                UserGroup::TABLE_FIELD_TITLE => $userGroupEntity->getTitle(),
            ]);
        $userGroupEntity->setId($userGroup->id);
    }
}
