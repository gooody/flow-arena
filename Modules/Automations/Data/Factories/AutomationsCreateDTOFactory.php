<?php

namespace Modules\Automations\Data\Factories;

use Modules\Automations\Data\DTO\AutomationsCreateDTO;
use Modules\Automations\Http\Requests\AutomationsCreateRequest;

/**
 * Class AutomationsDTOFactory 
 * @package Modules\Automations
 */
class AutomationsCreateDTOFactory 
{
    /**
     * @param AutomationsCreateRequest $automationsCreateRequest
     * @return AutomationsCreateDTO
     */
    public function create(AutomationsCreateRequest $automationsCreateRequest) : AutomationsCreateDTO
    {
        return new AutomationsCreateDTO(
            $automationsCreateRequest->getTitle(),
            $automationsCreateRequest->getAddOnId()
        );
    }
}
