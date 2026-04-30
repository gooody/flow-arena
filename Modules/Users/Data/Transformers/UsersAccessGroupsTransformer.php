<?php

namespace Modules\Users\Data\Transformers;

use App\Common\Base\Transformers\AbstractTransformer;
use Modules\Users\Domain\Entities\UsersAccessGroupsCollection;

/**
 * Class UsersAccessGroupsTransformer
 * @package Modules\Users
 *
 * @property  UsersAccessGroupsCollection $usersAccessGroupsCollection
 */
class UsersAccessGroupsTransformer extends AbstractTransformer
{
    public function __construct(
        private UsersAccessGroupsCollection $usersAccessGroupsCollection
    )
    { }

    protected function transform(): array
    {
        $groups = [];
        foreach($this->usersAccessGroupsCollection AS $group) {
            $groups[] = [
                "id" => $group->getId(),
                "title" => $group->getTitle(),
            ];            
        }
        return [
            "groups" => $groups,
        ];
    }
}
