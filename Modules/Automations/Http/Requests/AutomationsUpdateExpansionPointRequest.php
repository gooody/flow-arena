<?php

namespace Modules\Automations\Http\Requests;

use App\Common\Base\Http\Requests\AbstractRequest;

/**
 * Class AutomationsUpdateExpansionPointRequest
 * @package Modules\Automations
 * Request:
 *	{
 * 	  key: "string",
 * 	  label: "string",
 *  }
 *	
 */
class AutomationsUpdateExpansionPointRequest extends AbstractRequest
{
    public function rules(): array
    {
        return [
            "key" => "required|string",
            "label" => "nullable|string",    
        ];
    }

    /**
     * Getter for $key 
     * @type string
     * @return string
     */
    public function getKey(): string {
        return $this->key;
    }

    /**
     * Getter for $label 
     * @type string
     * @return string
     */
    public function getLabel(): string {
        return $this->label;
    }
}
