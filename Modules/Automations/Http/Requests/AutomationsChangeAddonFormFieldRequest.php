<?php

namespace Modules\Automations\Http\Requests;

use App\Common\Base\Http\Requests\AbstractRequest;

/**
 * Class AutomationsChangeAddonFormFieldRequest
 * @package Modules\Automations
 * Request:
 *	{
 * 	  option: "string",
 * 	  value: "string|number",
 *  }
 */
class AutomationsChangeAddonFormFieldRequest extends AbstractRequest
{
    public function rules(): array
    {
        return [
            "option" => "required|string",
            "value" => "required|string",
        ];
    }

    /**
     * Getter for $option 
     * @type string
     * @return string
     */
    public function getOption(): string {
        return $this->option;
    }

    /**
     * Getter for $value 
     * @type string|int
     * @return string|int
     */
    public function getValue(): string|int {
        return $this->value;
    }
}
