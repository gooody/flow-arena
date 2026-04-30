<?php

namespace Modules\Automations\Data\Factories;

use Modules\Automations\Data\DTO\AutomationsChangeAddonFormFieldDTO;
use Modules\Automations\Http\Requests\AutomationsChangeAddonFormFieldRequest;

/**
 * Class AutomationsChangeAddonFormFieldDTOFactory 
 * @package Modules\Automations
 */
class AutomationsChangeAddonFormFieldDTOFactory 
{
    /**
     * @param AutomationsChangeAddonFormFieldRequest $automationsChangeAddonFormFieldRequest
     * @return AutomationsChangeAddonFormFieldDTO
     */
    public function create(AutomationsChangeAddonFormFieldRequest $automationsChangeAddonFormFieldRequest) : AutomationsChangeAddonFormFieldDTO
    {
        return new AutomationsChangeAddonFormFieldDTO(
            $automationsChangeAddonFormFieldRequest->getOption(),
            $automationsChangeAddonFormFieldRequest->getValue()
        );
    }
}
