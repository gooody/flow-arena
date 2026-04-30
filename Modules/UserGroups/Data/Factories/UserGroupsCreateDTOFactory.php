<?php

namespace Modules\UserGroups\Data\Factories;

use Modules\UserGroups\Data\DTO\UserGroupsCreateDTO;
use Modules\UserGroups\Http\Requests\UserGroupsCreateRequest;

/**
 * Class UserGroupsCreateDTOFactory 
 * @package Modules\UserGroups
 */
class UserGroupsCreateDTOFactory 
{
    /**
     * @param UserGroupsCreateRequest $userGroupsCreateRequest
     * @return UserGroupsCreateDTO
     */
    public function create(UserGroupsCreateRequest $userGroupsCreateRequest) : UserGroupsCreateDTO
    {
        return new UserGroupsCreateDTO(
            $userGroupsCreateRequest->getTitle(),
            $userGroupsCreateRequest->getActive(),
            $userGroupsCreateRequest->getPermissions(),
            $userGroupsCreateRequest->getAvailableAddOns()
        );
    }
}
