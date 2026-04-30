<?php

namespace Modules\Automations\Http\Requests;

use App\Common\Base\Http\Requests\AbstractRequest;

/**
 * Class AutomationsUpdateRequest
 * @package Modules\Automations
 * Request:
 *	{
 * 	  title: "string",
 * 	  status: "number",
 *  }
 */
class AutomationsUpdateRequest extends AbstractRequest
{
    public function rules(): array
    {
        return [
            "title" => "required|string",
            "status" => "required|numeric",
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
     * Getter for $status 
     * @type int
     * @return int
     */
    public function getStatus(): int {
        return $this->status;
    }
}
