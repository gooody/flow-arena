<?php

namespace Modules\Automations\Data\Factories;

use Modules\Automations\Data\DTO\AutomationsChangeAddonPositionDTO;
use Modules\Automations\Http\Requests\AutomationsChangeAddonPositionRequest;

/**
 * Class AutomationsChangeAddonPositionDTOFactory 
 * @package Modules\Automations
 */
class AutomationsChangeAddonPositionDTOFactory 
{
    /**
     * @param AutomationsChangeAddonPositionRequest $automationsChangeAddonPositionRequest
     * @return AutomationsChangeAddonPositionDTO
     */
    public function create(AutomationsChangeAddonPositionRequest $automationsChangeAddonPositionRequest) : AutomationsChangeAddonPositionDTO
    {
        return new AutomationsChangeAddonPositionDTO(
            $automationsChangeAddonPositionRequest->getId(),
            $automationsChangeAddonPositionRequest->getDataX(),
            $automationsChangeAddonPositionRequest->getDataY(),
        );
    }
}
