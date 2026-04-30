<?php

namespace Modules\UserGroups\Data\Transformers;

use App\Common\Base\Transformers\AbstractTransformer;
use Modules\UserGroups\Domain\Entities\UserGroupsAvailableServersCollection;

/**
 * Class UserGroupsAvailableServersTransformer
 * @package Modules\UserGroups
 *
 * @property  UserGroupsAvailableServersCollection $userGroupsAvailableServersCollection
 */
class UserGroupsAvailableServersTransformer extends AbstractTransformer
{
    public function __construct(
        private UserGroupsAvailableServersCollection $userGroupsAvailableServersCollection
    )
    { }

    protected function transform(): array
    {
        $servers = [];
        foreach( $this->userGroupsAvailableServersCollection AS $server) {
            $servers[] =  [ 
                'id' => $addOn->getId(),
                'title' => $addOn->getTitle(),
            ];
        }

        return [
            "servers" => $servers
        ];
    }
}
