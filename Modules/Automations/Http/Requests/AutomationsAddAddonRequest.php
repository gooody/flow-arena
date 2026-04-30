<?php

namespace Modules\Automations\Http\Requests;

use App\Common\Base\Http\Requests\AbstractRequest;

/**
 * Class AutomationsAddAddonRequest
 * @package Modules\Automations
 * Request:
 *	{
 * 	  addOnId: "number",
 * 	  from: "number",
 * 	  to: "number",
 *  }
 */
class AutomationsAddAddonRequest extends AbstractRequest
{
    public function rules(): array
    {
        return [
            "addOnId" => "required|integer|exists:add_ons,id",
            "expansionPointId" => "required|integer|exists:automation_expansion_points,id",
            "from" => "required|integer",
            "to" => "integer|nullable",
            "x" => "required|integer",
            "y" => "required|integer",
        ];
    }

    /**
     * Getter for $addOnId 
     * @type int
     * @return int
     */
    public function getAddOnId(): int {
        return $this->addOnId;
    }

    /**
     * Getter for $expansionPointId 
     * @type int
     * @return int
     */
    public function getExpansionPointId(): int {
        return $this->expansionPointId;
    }

    /**
     * Getter for $from 
     * @type int
     * @return int
     */
    public function getFrom(): int {
        return $this->from;
    }

    /**
     * Getter for $to 
     * @type int
     * @return int
     */
    public function getTo(): int|null {
        return $this->to;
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
}
