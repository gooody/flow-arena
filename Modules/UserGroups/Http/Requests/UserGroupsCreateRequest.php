<?php

namespace Modules\UserGroups\Http\Requests;

use App\Common\Base\Http\Requests\AbstractRequest;
use Illuminate\Support\Collection;

/**
 * Class UserGroupsCreateRequest
 * @package Modules\UserGroups
 * Request:
 *	{
 * 	  title: "string",
 * 	  active: "boolean|int",
 * 	  permissions: "string[]",
 * 	  availableAddOns: "int[]",
 *  }
 *	
 */
class UserGroupsCreateRequest extends AbstractRequest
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
     * @type bool|int
     * @return bool|int
     */
    public function getActive(): bool|int {
        return $this->active ?? 1;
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
