<?php

namespace Modules\UserGroups\Domain\Entities;
use App\Core\Contracts\UserGroupAddOn\Entities\UserGroupAddOnEntityInterface;

/**
 * Class UserGroupsLoadUserGroupAddonEntity
 * @package Modules\UserGroups
 * @property  int $addOnId
 */
class UserGroupsLoadUserGroupAddonEntity implements UserGroupAddOnEntityInterface
{
    function __construct(
        private int $addOnId      
    )
    {}

    /**
     * Getter for $addOnId 
     * @return int
     */
    public function getAddOnId(): int 
	{
        return $this->addOnId;
    }

}
