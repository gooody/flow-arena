<?php

namespace Modules\Profile\Domain\Entities;
use App\Core\Contracts\UserSetting\Entities\UserSettingCollectionInterface;
use Illuminate\Support\Collection;

/**
 * Class ProfileSettingsLoadCollection
 * @package Modules\Profile
 */
class ProfileSettingsLoadCollection extends Collection implements UserSettingCollectionInterface
{
}
