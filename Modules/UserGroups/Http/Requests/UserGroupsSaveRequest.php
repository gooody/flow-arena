<?php

namespace Modules\UserGroups\Http\Requests;

use App\Common\Base\Http\Requests\AbstractRequest;
use Illuminate\Support\Collection;

/**
 * Class UserGroupsSaveRequest
 * @package Modules\UserGroups
 * Request:
 *	{
 * 	  title: "string",
 * 	  active: "boolean",
 * 	  allowedServers: "number[]",
 * 	  permissions: "number[]",
 * 	  availableAddOns: "number[]",
 *  }
 *	
 */
class UserGroupsSaveRequest extends AbstractRequest
{
    public function rules(): array
    {
        return [
            "title" => "required|string",
            "active" => "boolean",
            "allowedServers" => "array",
            'allowedServers.*' => 'integer',
            "permissions" => "array",
            "permissions.*" => "string",
            "availableAddOns" => "array",
            "availableAddOns.*" => "integer",
        ];
    }

    /**
     * Getter for $title 
     * @type string
     * @return string
     */
    public function getTitle(): string {
        return $this->title;
    }

    /**
     * Getter for $active 
     * @type bool
     * @return bool
     */
    public function getActive(): bool {
        return $this->active ?? 1;
    }

    /**
     * Getter for $allowedServers 
     * @type array
     * @return array
     */
    public function getAllowedServers(): array {
        return $this->allowedServers ?? [];
    }

    /**
     * Getter for $permissions 
     * @type array
     * @return array
     */
    public function getPermissions(): array {
        return $this->permissions ?? [];
    }

    /**
     * Getter for $availableAddOns 
     * @type array
     * @return array
     */
    public function getAvailableAddOns(): array {
        return $this->availableAddOns ?? [];
    }
}
