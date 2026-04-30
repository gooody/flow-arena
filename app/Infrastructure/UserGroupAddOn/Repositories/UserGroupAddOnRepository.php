<?php

namespace App\Infrastructure\UserGroupAddOn\Repositories;

use App\Infrastructure\UserGroupAddOn\Contracts\UserGroupAddOnInterface;
use App\Core\Models\UserGroupAddOn;
use App\Core\Contracts\UserGroupAddOn\Entities\UserGroupAddOnEntityInterface;
use App\Core\Contracts\UserGroupAddOn\Entities\UserGroupAddOnCollectionInterface;

class UserGroupAddOnRepository implements UserGroupAddOnInterface
{
    public function deleteByUserGroup(int $userGroupId):void
    {
        UserGroupAddOn::where(UserGroupAddOn::TABLE_FIELD_USER_GROUP_ID, $userGroupId)
                                ->delete();
    }

    public function addRelations(array $relations):void
    {
        $preparedRelations = array_map(function(UserGroupAddOnEntityInterface $item) {
            return [
                UserGroupAddOn::TABLE_FIELD_USER_GROUP_ID => $item->getUserGroupId(),
                UserGroupAddOn::TABLE_FIELD_ADDON_ID => $item->getAddonId(),
            ];
        }, $relations);

        if (count($preparedRelations)) {
            UserGroupAddOn::insert($preparedRelations);
        }
    }


    
}
