<?php

namespace Modules\UserGroups\UseCases;
use App\Common\Base\UseCases\AbstractUseCase;

/**
 * Class UserGroupsAdminPanelPermissionsUseCase
 * @package Modules\UserGroups
 */
class UserGroupsAdminPanelPermissionsUseCase extends AbstractUseCase
{
    /**
     * @return array
     */
    public function execute(): array
    {
        return config('permissions');
    }
    
}
