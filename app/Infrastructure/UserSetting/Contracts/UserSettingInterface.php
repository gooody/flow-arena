<?php

namespace App\Infrastructure\UserSetting\Contracts;

use App\Core\Models\UserSetting;
use App\Core\Contracts\UserSetting\Entities\UserSettingEntityInterface;
use App\Core\Contracts\UserSetting\Entities\UserSettingCollectionInterface;

/**
 * Infrastructure contract for accessing UserSetting data.
 *
 * Defines methods for retrieving and persisting UserSetting relations
 * from the data source (e.g. database, external API).
 *
 * Implemented by repositories.
 */
interface UserSettingInterface 
{
    public function load(int $id, string $entityClass)  :UserSettingEntityInterface;

    public function getCurrentUserSetting(string $collectionClass): UserSettingCollectionInterface;

    public function updateCurrentUserSetting(string $key, string $value): void;



}
