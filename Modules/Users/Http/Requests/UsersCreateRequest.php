<?php

namespace Modules\Users\Http\Requests;

use App\Common\Base\Http\Requests\AbstractRequest;
use Illuminate\Validation\Rules\Exists;

/**
 * Class UsersCreateRequest
 * @package Modules\Users
 * Request:
 *	{
 * 	  name: "string",
 * 	  lastName: "string",
 * 	  email: "string",
 * 	  active: "int",
 * 	  accessGroups: "string[]",
 *  }
 *	
 */
class UsersCreateRequest extends AbstractRequest
{

    public function rules(): array
    {
        return [
            "name" => "required|string",
            "lastName" => "required|string",
            "email" => "required|email|unique:users,email",
            "active" => "required|integer|in:0,1",
            'password' => 'required|min:6|confirmed',
            "accessGroups" => "nullable|array",
            "accessGroups.*" => "int",
        ];
    }

    /**
     * Getter for $name 
     * @type string
     * @return string
     */
    public function getName(): string {
        return $this->name;
    }

    /**
     * Getter for $lastName 
     * @type string
     * @return string
     */
    public function getLastName(): string {
        return $this->lastName;
    }

    /**
     * Getter for $email 
     * @type string
     * @return string
     */
    public function getEmail(): string {
        return $this->email;
    }

    /**
     * Getter for $active 
     * @type int
     * @return int
     */
    public function getActive(): int {
        return $this->active;
    }

    /**
     * Getter for $accessGroups 
     * @type array
     * @return array
     */
    public function getAccessGroups(): array {
        return $this->accessGroups ?? [];
    }
    
    /**
     * Getter for $password 
     * @type string
     * @return string
     */
    public function getPassword(): string {
        return $this->password;
    }
}
