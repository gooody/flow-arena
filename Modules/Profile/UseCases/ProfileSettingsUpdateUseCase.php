<?php

namespace Modules\Profile\UseCases;
use App\Common\Base\UseCases\AbstractUseCase;
use Modules\Profile\Data\DTO\ProfileSettingsUpdateDTO;
use App\Infrastructure\UserSetting\Contracts\UserSettingInterface;	 

/**
 * Class ProfileSettingsUpdateUseCase
 * @package Modules\Profile
 * @property  $void $profileSettingsUpdateRepository
 */
class ProfileSettingsUpdateUseCase extends AbstractUseCase
{
    public function __construct( 
        private UserSettingInterface $repository
    )
    { }

    /**
     * @param ProfileSettingsUpdateDTO $profileSettingsUpdateDTO 
     * @return void
     */
    public function execute( ProfileSettingsUpdateDTO $profileSettingsUpdateDTO ): void
    {
        $this->repository->updateCurrentUserSetting(
                    $profileSettingsUpdateDTO->getName(), 
                    $profileSettingsUpdateDTO->getValue()
                );
    }
    
}
