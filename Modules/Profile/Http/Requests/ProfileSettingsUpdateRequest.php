<?php
namespace Modules\Profile\Http\Requests;

use App\Common\Base\Http\Requests\AbstractRequest;

/**
 * Class ProfileSettingsUpdateRequest
 * @package Modules\Profile
 * Request:
 *	{
 * 	  name: "string",
 * 	  value: "string",
 *  }
 *	
 */
class ProfileSettingsUpdateRequest extends AbstractRequest
{
    public function rules(): array
    {
        return [
            "name" => "required|string|max:255",
            "value" => "required|string|max:255",
        ];
    }

    /**
     * Getter for $name 
     * @type string
     * @return string
     */
    public function getName():string 
    {
        return $this->name;
    }

    /**
     * Getter for $value 
     * @type string
     * @return string
     */
    public function getValue():string 
    {
        return $this->value;
    }
}
