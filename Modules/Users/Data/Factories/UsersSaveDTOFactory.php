<?php
namespace Modules\Users\Data\Factories;

use Modules\Users\Data\DTO\UsersSaveDTO;
use Modules\Users\Http\Requests\UsersSaveRequest;

/**
 * Class UsersSaveDTOFactory 
 * @package Modules\Users
 */
class UsersSaveDTOFactory 
{
    /**
     * @param string $name
     * @param string $lastName
     * @param bool $active
     * @param string $password
     * @return UsersSaveDTO
     */
    public function create(UsersSaveRequest $request) : UsersSaveDTO
    {
        return new UsersSaveDTO(
            $request->name, 
            $request->lastName, 
            !!$request->active, 
            $request->password,
            $request->accessGroups
        );
    }
}
