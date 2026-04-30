<?php

namespace Modules\Profile\Domain\Factories;
use App\Core\Contracts\UserSetting\Entities\UserSettingEntityInterface;
use Modules\Profile\Domain\Entities\ProfileSettingsLoadCollection;

/**
 * Class ProfileSettingsLoadCollectionFactory
 * @package Modules\Profile
 */
class ProfileSettingsLoadCollectionFactory implements UserSettingEntityInterface
{
    /**
     * @param iterable $collection Raw dataset (e.g. array, collection, query result)
     * @return ProfileSettingsLoadCollection
     */
    static function create(iterable $collection): ProfileSettingsLoadCollection
    {
        return new ProfileSettingsLoadCollection( 
            $collection->map(
                [ProfileSettingsLoadEntityFactory::class, 'create'],
            ) 
        );
    }
}
