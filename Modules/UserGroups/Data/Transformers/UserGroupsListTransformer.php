<?php

namespace Modules\UserGroups\Data\Transformers;

use App\Common\Base\Transformers\AbstractTransformer;
use Modules\UserGroups\Domain\Entities\UserGroupsListCollection;

/**
 * Class UserGroupsListTransformer
 * @package Modules\UserGroups
 *
 * @property  UserGroupsListCollection $userGroupsListCollection
 */
class UserGroupsListTransformer extends AbstractTransformer
{
    public function __construct(
        private UserGroupsListCollection $userGroupsListCollection
    )
    { }

    protected function transform(): array
    {
        $list = [];
        foreach($this->userGroupsListCollection AS $userGroup) {
            $list[] = [ 
                'id' => $userGroup->getId(), 
                'title' => $userGroup->getTitle(),
            ];
        }

        return [
            "list" => $list,
        ];
    }
}
