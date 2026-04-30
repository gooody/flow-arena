<?php

namespace Modules\Automations\Http\Requests;

use App\Common\Base\Http\Requests\AbstractRequest;
use Illuminate\Validation\Rules\Exists;

/**
 * Class AutomationsCreateRequest
 * @package Modules\Automations
 * Request:
 *	{
 * 	  title: "string",
 * 	  addOnId: "int",
 *  }
 */
class AutomationsCreateRequest extends AbstractRequest
{
    public function rules(): array
    {
        return [
            "title" => "required|string",
            "addOnId" => "required|integer|exists:add_ons,id",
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
     * Getter for $addOnId 
     * @type int
     * @return int
     */
    public function getAddOnId(): int {
        return $this->addOnId;
    }
}
