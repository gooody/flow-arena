<?php

namespace Modules\Automations\Data\Factories;

use Modules\Automations\Data\DTO\AutomationsChangeExpansionPointPositionDTO;
use Modules\Automations\Http\Requests\AutomationsChangeExpansionPointPositionRequest;

/**
 * Class AutomationsChangeExpansionPointPositionDTOFactory 
 * @package Modules\Automations
 */
class AutomationsChangeExpansionPointPositionDTOFactory 
{
    /**
     * @param AutomationsChangeExpansionPointPositionRequest $automationsChangeExpansionPointPositionRequest
     * @return AutomationsChangeExpansionPointPositionDTO
     */
    public function create(AutomationsChangeExpansionPointPositionRequest $automationsChangeExpansionPointPositionRequest) : AutomationsChangeExpansionPointPositionDTO
    {
        return new AutomationsChangeExpansionPointPositionDTO(
            $automationsChangeExpansionPointPositionRequest->getId(),
            $automationsChangeExpansionPointPositionRequest->getDataX(),
            $automationsChangeExpansionPointPositionRequest->getDataY(),
        );
    }
}
