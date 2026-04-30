<?php

namespace Modules\UserGroups\Data\Factories;

use Modules\UserGroups\Data\DTO\UserGroupsSaveDTO;
use Modules\UserGroups\Http\Requests\UserGroupsSaveRequest;

/**
 * Class UserGroupsSaveDTOFactory 
 * @package Modules\UserGroups
 */
class UserGroupsSaveDTOFactory 
{
    /**
     * @param UserGroupsSaveRequest $userGroupsSaveRequest
     * @return UserGroupsSaveDTO
     */
    public function create(UserGroupsSaveRequest $userGroupsSaveRequest) : UserGroupsSaveDTO
    {
        return new UserGroupsSaveDTO(
            $userGroupsSaveRequest->getTitle(),
            $userGroupsSaveRequest->getActive(),
            $userGroupsSaveRequest->getAllowedServers(),
            $userGroupsSaveRequest->getPermissions(),
            $userGroupsSaveRequest->getAvailableAddOns()
        );
    }
}
