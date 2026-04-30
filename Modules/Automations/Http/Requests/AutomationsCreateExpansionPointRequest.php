<?php

namespace Modules\Automations\Http\Requests;

use App\Common\Base\Http\Requests\AbstractRequest;

/**
 * Class AutomationsCreateExpansionPointRequest
 * @package Modules\Automations
 * Request:
 *	{
 * 	  key: "string",
 * 	  x: "number",
 * 	  y: "number",
 *  }
 */
class AutomationsCreateExpansionPointRequest extends AbstractRequest
{
    public function rules(): array
    {
        return [
            'key' => 'required_unless:keyIsNulleble,true|nullable|string',
            'keyIsNulleble' => 'boolean',
            "x" => "required|numeric",
            "y" => "required|numeric",
            "to" => "nullable|numeric",     
            "label" => "nullable|string",            
        ];
    }

    /**
     * Getter for $key 
     * @type string|null
     * @return string|null
     */
    public function getKey(): string|null {
        return $this->key;
    }

    /**
     * Getter for $label 
     * @type string
     * @return string
     */
    public function getLabel(): string {
        return $this->label ?? '';
    }

    /**
     * Getter for $x 
     * @type int
     * @return int
     */
    public function getX(): int {
        return $this->x;
    }

    /**
     * Getter for $y 
     * @type int
     * @return int
     */
    public function getY(): int {
        return $this->y;
    }

    /**
     * Getter for $to 
     * @type int|null
     * @return int|null
     */
    public function getTo(): int|null {
        return $this->to;
    }
}
