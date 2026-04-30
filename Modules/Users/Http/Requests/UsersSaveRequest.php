<?php
namespace Modules\Users\Http\Requests;

use App\Common\Base\Http\Requests\AbstractRequest;
use Illuminate\Validation\Rules\Required;

/**
 * Class UsersSaveRequest
 * @package Modules\Users
 * Request:
 *	{
 * 	  name: "string",
 * 	  lastName: "string",
 * 	  active: "boolean",
 * 	  password: "string",
 *    password_confirmation: "string",
 *  }
 *	
 */
class UsersSaveRequest extends AbstractRequest
{

    public function rules(): array
    {
        return [
            "name" => "required|string",
            "lastName" => "required|string",
            "active" => "required|boolean",
            'password' => 'nullable|min:6|confirmed',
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
     * Getter for $active 
     * @type bool
     * @return bool
     */
    public function getActive(): bool {
        return $this->active;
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
