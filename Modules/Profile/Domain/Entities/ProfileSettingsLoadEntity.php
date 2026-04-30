<?php

namespace Modules\Profile\Domain\Entities;
use App\Core\Contracts\UserSetting\Entities\UserSettingEntityInterface;

/**
 * Class ProfileSettingsLoadEntity
 * @package Modules\Profile
 * @property string $name
 * @property string $lastName
 * @property string $email
 */
class ProfileSettingsLoadEntity implements UserSettingEntityInterface
{
    function __construct(
        private string $key,
        private string $value
    )
    {}

    /**
     * Getter for $key 
     * @return string
     */
    public function getKey(): string 
	{
        return $this->key;
    }

    /**
     * Getter for $value 
     * @return string
     */
    public function getValue(): string 
	{
        return $this->value;
    }

}
