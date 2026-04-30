<?php
namespace Modules\Profile\Data\Factories;
use Modules\Profile\Data\DTO\ProfileSaveDTO;
use Modules\Profile\Http\Requests\ProfileSaveRequest;

/**
 * Class ProfileSaveDTOFactory 
 * @package Modules\Profile
 */
class ProfileSaveDTOFactory 
{
    /**
     * @param ProfileSaveRequest $request
     * @return ProfileSaveDTO
     */
    public function create(ProfileSaveRequest $request) : ProfileSaveDTO
    {
        return new ProfileSaveDTO(
            $request->getName(), 
            $request->getLastName(), 
            //$request->getActive(), 
            $request->getPassword()
        );
    }
}
