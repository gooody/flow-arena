<?php

namespace App\Core\Contracts\UserSetting\Factories;
use App\Core\Contracts\UserSetting\Entities\UserSettingEntityInterface;

/**
 * Factory contract for creating UserSettingEntity instances.
 */
interface UserSettingEntityFactoryInterface 
{
    static function create($entity):UserSettingEntityInterface;
}
