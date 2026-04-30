<?php

namespace Modules\UserGroups\Data\Transformers;

use App\Common\Base\Transformers\AbstractTransformer;

/**
 * Class UserGroupsAdminPanelPermissionsTransformer
 * @package Modules\UserGroups
 *
 * @property  array $userGroupsAdminPanelPermissions
 */
class UserGroupsAdminPanelPermissionsTransformer extends AbstractTransformer
{
    public function __construct(
        private array $userGroupsAdminPanelPermissions
    )
    { }

    protected function transform(): array
    {
        $permissions = [];
        foreach($this->userGroupsAdminPanelPermissions AS $key => $title) {
            $permissions[] = [
                 'id' => $key, 
                 'title' => $title,
            ];
        }

        return [
            "permissions" => $permissions,
        ];
    }
}
