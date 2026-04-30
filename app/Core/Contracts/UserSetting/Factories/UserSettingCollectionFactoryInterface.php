<?php

namespace App\Core\Contracts\UserSetting\Factories;
use App\Core\Contracts\UserSetting\Entities\UserSettingCollectionInterface;

/**
 * Factory contract for creating collections of UserSetting entities.
 */
interface UserSettingCollectionFactoryInterface 
{
    static function create(iterable $collection) : UserSettingCollectionInterface;
}
