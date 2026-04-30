<?php

namespace Modules\AddOns\Http\Requests;

use App\Common\Base\Http\Requests\AbstractRequest;

/**
 * Class AddOnsStatusChangeRequest
 * @package Modules\AddOns
 * Request:
 *	{
 * 	  status: "string",
 *  }
 *	
 */
class AddOnsStatusChangeRequest extends AbstractRequest
{

    public function rules(): array
    {
        return [
            "status" => "required|string",
        ];
    }

    /**
     * Getter for $status 
     * @type string
     * @return string
     */
    public function getStatus(): string {
        return $this->status;
    }
}
