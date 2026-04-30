<?php

namespace Modules\Profile\Domain\Factories;
use App\Core\Contracts\UserSetting\Factories\UserSettingEntityFactoryInterface;
use Modules\Profile\Domain\Entities\ProfileSettingsLoadEntity;

/**
 * Class ProfileSettingsLoadEntityFactory
 * @package Modules\Profile
 */
class ProfileSettingsLoadEntityFactory implements UserSettingEntityFactoryInterface
{
    /**
     * @property  $entity
     * @return ProfileSettingsLoadEntity
     */
    static function create($entity): ProfileSettingsLoadEntity
    {
        return new ProfileSettingsLoadEntity(
            $entity->key,
            $entity->value
        );
    }
}

