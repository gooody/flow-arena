<?php

namespace Modules\UserGroups\Data\Transformers;

use App\Common\Base\Transformers\AbstractTransformer;
use Modules\UserGroups\Domain\Entities\UserGroupsLoadEntity;

/**
 * Class UserGroupsLoadTransformer
 * @package Modules\UserGroups
 *
 * @property  UserGroupsLoadEntity $userGroup
 */
class UserGroupsLoadTransformer extends AbstractTransformer
{
    public function __construct(
        private UserGroupsLoadEntity $userGroup
    )
    { }

    protected function transform(): array
    {
        $permissions = [];
        foreach($this->userGroup->getPermissions() AS $permission) {
            $permissions[] = $permission->getPermission();
        }

        $availableAddOns = [];
        foreach($this->userGroup->getAvailableAddOns() AS $addOn) {
            $availableAddOns[] = $addOn->getAddOnId();
        }
        
        return [
            "group" => [
                'id' => $this->userGroup->getId(),
                'title'=>$this->userGroup->getTitle(),
                'active'=> !!$this->userGroup->getActive(),
                'createdAt'=>$this->userGroup->getCreatedAt(),
                'permissions'=>$permissions,
                'allowedServers'=>[], // ... TODO:: this functionality:
                'availableAddOns'=>$availableAddOns,
            ]
        ];
    }
}
