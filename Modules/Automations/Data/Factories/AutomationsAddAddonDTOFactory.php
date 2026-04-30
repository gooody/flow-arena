<?php

namespace Modules\Automations\Data\Factories;

use Modules\Automations\Data\DTO\AutomationsAddAddonDTO;
use Modules\Automations\Http\Requests\AutomationsAddAddonRequest;

/**
 * Class AutomationsAddAddonDTOFactory 
 * @package Modules\Automations
 */
class AutomationsAddAddonDTOFactory 
{
    /**
     * @param AutomationsAddAddonRequest $automationsAddAddonRequest
     * @return AutomationsAddAddonDTO
     */
    public function create(AutomationsAddAddonRequest $automationsAddAddonRequest) : AutomationsAddAddonDTO
    {
        return new AutomationsAddAddonDTO(
            $automationsAddAddonRequest->getAddOnId(),
            $automationsAddAddonRequest->getExpansionPointId(),
            $automationsAddAddonRequest->getFrom(),
            $automationsAddAddonRequest->getTo(),
            $automationsAddAddonRequest->getX(),
            $automationsAddAddonRequest->getY()
        );
    }
}
