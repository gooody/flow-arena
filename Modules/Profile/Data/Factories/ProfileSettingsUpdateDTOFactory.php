<?php
namespace Modules\Profile\Data\Factories;

use Modules\Profile\Data\DTO\ProfileSettingsUpdateDTO;
use Modules\Profile\Http\Requests\ProfileSettingsUpdateRequest;

/**
 * Class ProfileSettingsUpdateDTOCreateFactory 
 * @package Modules\Profile
 */
class ProfileSettingsUpdateDTOFactory 
{
    /**
     * @param string $name
     * @param mixed $value
     * @return ProfileSettingsUpdateDTO
     */
    public function create(ProfileSettingsUpdateRequest $request) : ProfileSettingsUpdateDTO
    {
        return new ProfileSettingsUpdateDTO(
            $request->getName(),
            $request->getValue()
        );
    }
}