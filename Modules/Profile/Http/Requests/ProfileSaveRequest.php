<?php
namespace Modules\Profile\Http\Requests;

use App\Common\Base\Http\Requests\AbstractRequest;

/**
 * Class ProfileSaveRequest
 * @package Modules\Profile
 * Request:
 *  {
 *    name: "string",
 *    lastName: "string",
 *    password: "string",
 *    password_confirmation: "string",
 *  }
 *
 */
class ProfileSaveRequest extends AbstractRequest
{
    public function rules(): array
    {
        return [
            'name' => 'required|string',
            'lastName' => 'required|string',
             //'active' =>  'required|string',
            'password' => 'nullable|min:6|confirmed',
             //'password_confirmation' => ['required', Rule::in(['password'])],
        ];
    }

    /**
     * Getter for $name 
     * @type string
     * @return string
     */
    public function getName():string {
        return $this->name;
    }

    /**
     * Getter for $lastName 
     * @type string
     * @return string
     */
    public function getLastName():string {
        return $this->lastName;
    }

    // /**
    //  * Getter for $active 
    //  * @type string
    //  * @return string
    //  */
    // public function getActive():string {
    //     return $this->active;
    // }

    /**
     * Getter for $password 
     * @type string
     * @return string
     */
    public function getPassword():string|null {
        return $this->password;
    }

}
