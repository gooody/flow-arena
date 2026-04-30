<?php

namespace App\Infrastructure\UserGroupAddOn\Contracts;

use App\Core\Models\UserGroupAddOn;
use App\Core\Contracts\UserGroupAddOn\Entities\UserGroupAddOnEntityInterface;
use App\Core\Contracts\UserGroupAddOn\Entities\UserGroupAddOnCollectionInterface;

/**
 * Infrastructure contract for accessing UserGroupAddOn data.
 *
 * Defines methods for retrieving and persisting UserGroupAddOn relations
 * from the data source (e.g. database, external API).
 *
 * Implemented by repositories.
 */
interface UserGroupAddOnInterface 
{
    public function deleteByUserGroup(int $userGroupId):void;
    
    public function addRelations(array $relations):void;

}
