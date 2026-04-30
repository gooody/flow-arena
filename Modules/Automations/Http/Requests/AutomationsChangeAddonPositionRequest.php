<?php

namespace Modules\Automations\Http\Requests;

use App\Common\Base\Http\Requests\AbstractRequest;
use Illuminate\Support\Facades\Validator;

/**
 * Class AutomationsChangeAddonPositionRequest
 * @package Modules\Automations
 * Request:
 *	{
 * 	  id: "number",
 *	  data: {
 *	  	x: "number",
 *	  	y: "number",
 *	  },
 *  }
 */
class AutomationsChangeAddonPositionRequest extends AbstractRequest
{
    public function rules(): array
    {
        return [
            "id" => "required|integer",
            "data" => "required|array",
            "data.x" => "required|numeric",
            "data.y" => "required|numeric",
        ];
    }

    /**
     * Getter for $id 
     * @type int
     * @return int
     */
    public function getId(): int {
        return $this->id;
    }

    /**
     * Getter for $data['x']
     * @type int
     * @return int
     */
    public function getDataX(): int {
        return $this->data['x'];
    }

    /**
     * Getter for $data['y']
     * @type int
     * @return int
     */
    public function getDataY(): int {
        return $this->data['y'];
    }
}
