<?php

namespace Modules\Automations\Data\Factories;

use Modules\Automations\Data\DTO\AutomationsCreateExpansionPointDTO;
use Modules\Automations\Http\Requests\AutomationsCreateExpansionPointRequest;

/**
 * Class AutomationsCreateExpansionPointDTOFactory 
 * @package Modules\Automations
 */
class AutomationsCreateExpansionPointDTOFactory 
{
    /**
     * @param AutomationsCreateExpansionPointRequest $automationsCreateExpansionPointRequest
     * @return AutomationsCreateExpansionPointDTO
     */
    public function create(AutomationsCreateExpansionPointRequest $automationsCreateExpansionPointRequest) : AutomationsCreateExpansionPointDTO
    {
        return new AutomationsCreateExpansionPointDTO(
            $automationsCreateExpansionPointRequest->getKey(),
            $automationsCreateExpansionPointRequest->getX(),
            $automationsCreateExpansionPointRequest->getY(),
            $automationsCreateExpansionPointRequest->getTo(),
            $automationsCreateExpansionPointRequest->getLabel()
        );
    }
}
