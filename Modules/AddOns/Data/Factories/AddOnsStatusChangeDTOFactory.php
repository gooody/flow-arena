<?php

namespace Modules\AddOns\Data\Factories;

use Modules\AddOns\Data\DTO\AddOnsStatusChangeDTO;
use Modules\AddOns\Http\Requests\AddOnsStatusChangeRequest;

/**
 * Class AddOnsStatusChangeDTOFactory 
 * @package Modules\AddOns
 */
class AddOnsStatusChangeDTOFactory 
{
    /**
     * @param AddOnsStatusChangeRequest $addOnsStatusChangeRequest
     * @return AddOnsStatusChangeDTO
     */
    public function create(AddOnsStatusChangeRequest $addOnsStatusChangeRequest) : AddOnsStatusChangeDTO
    {
        return new AddOnsStatusChangeDTO(
            $addOnsStatusChangeRequest->getStatus()
        );
    }
}
