<?php
namespace Modules\Automations\Data\Factories;

use Modules\Automations\Data\DTO\AutomationsUpdateExpansionPointDTO;
use Modules\Automations\Http\Requests\AutomationsUpdateExpansionPointRequest;

/**
 * Class ModuleNameDTOFactory 
 * @package Modules\Automations
 */
class AutomationsUpdateExpansionPointDTOFactory 
{
    /**
     * @param AutomationsUpdateExpansionPointRequest $automationsUpdateExpansionPointRequest
     * @return AutomationsUpdateExpansionPointDTO
     */
    public function create(
        AutomationsUpdateExpansionPointRequest $automationsUpdateExpansionPointRequest
    ) : AutomationsUpdateExpansionPointDTO
    {
        return new AutomationsUpdateExpansionPointDTO(
            $automationsUpdateExpansionPointRequest->getKey(),
            $automationsUpdateExpansionPointRequest->getLabel(),
        );
    }
}
