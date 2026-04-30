<?php

namespace Modules\UserGroups\Data\Transformers;

use App\Common\Base\Transformers\AbstractTransformer;
use Modules\UserGroups\Domain\Entities\UserGroupsAvailableAddOnsCollection;

/**
 * Class UserGroupsAvailableAddOnsTransformer
 * @package Modules\UserGroups
 *
 * @property  UserGroupsAvailableAddOnsCollection $userGroupsAvailableAddOnsCollection
 */
class UserGroupsAvailableAddOnsTransformer extends AbstractTransformer
{
    public function __construct(
        private UserGroupsAvailableAddOnsCollection $userGroupsAvailableAddOnsCollection
    )
    { }

    protected function transform(): array
    {
        $addOns = [];
        foreach($this->userGroupsAvailableAddOnsCollection AS $addOn) {
            $addOns[] = [
                'id' => $addOn->getId(),
                'title' => $addOn->getTitle(),
            ];
        }
        
        return [
            "addOns" => $addOns
        ];
    }
}
