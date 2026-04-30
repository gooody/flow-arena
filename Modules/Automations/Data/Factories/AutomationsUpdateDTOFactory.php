<?php

namespace Modules\Automations\Data\Factories;

use Modules\Automations\Data\DTO\AutomationsUpdateDTO;
use Modules\Automations\Http\Requests\AutomationsUpdateRequest;

/**
 * Class AutomationsDTOFactory 
 * @package Modules\Automations
 */
class AutomationsUpdateDTOFactory 
{
    /**
     * @param AutomationsUpdateRequest $automationsUpdateRequest
     * @return AutomationsUpdateDTO
     */
    public function create(AutomationsUpdateRequest $automationsUpdateRequest) : AutomationsUpdateDTO
    {
        return new AutomationsUpdateDTO(
            $automationsUpdateRequest->getTitle(),
            $automationsUpdateRequest->getStatus()
        );
    }
}
