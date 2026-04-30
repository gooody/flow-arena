<?php
namespace Modules\Users\Data\Factories;

use Modules\Users\Data\DTO\UsersCreateDTO;
use Modules\Users\Http\Requests\UsersCreateRequest;

/**
 * Class UsersCreateDTOFactory 
 * @package Modules\Users
 */
class UsersCreateDTOFactory 
{
    /**
     * @param string $name
     * @param string $lastName
     * @param string $email
     * @param bool $active
     * @param array $accessGroups
     * @param array $password
     * @return UsersCreateDTO
     */
    public function create(UsersCreateRequest $request) : UsersCreateDTO
    {
        return new UsersCreateDTO(
            $request->name,
            $request->lastName,
            $request->email,
            !!$request->active,
            $request->accessGroups,
            $request->password
        );
    }
}
