<?php

namespace Modules\Profile\UseCases;
use App\Common\Base\UseCases\AbstractUseCase;
use Modules\Profile\Domain\Entities\ProfileSettingsLoadCollection;
use App\Infrastructure\UserSetting\Contracts\UserSettingInterface;	 
use Modules\Profile\Domain\Factories\ProfileSettingsLoadCollectionFactory;

/**
 * Class ProfileSettingsLoadUseCase
 * @package Modules\Profile
 * @property  UserSettingInterface $repository
 */
class ProfileSettingsLoadUseCase extends AbstractUseCase
{
    public function __construct( 
        private UserSettingInterface $repository,
    )
    { }

    /**
     * @return ProfileSettingsLoadCollection
     */
    public function execute( ): ProfileSettingsLoadCollection
    {
        return $this->repository->getCurrentUserSetting(ProfileSettingsLoadCollectionFactory::class);
    }
    
}
