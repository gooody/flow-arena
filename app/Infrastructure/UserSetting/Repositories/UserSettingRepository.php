<?php

namespace App\Infrastructure\UserSetting\Repositories;

use App\Infrastructure\UserSetting\Contracts\UserSettingInterface;
use App\Core\Models\UserSetting;
use App\Core\Contracts\UserSetting\Entities\UserSettingEntityInterface;
use App\Core\Contracts\UserSetting\Entities\UserSettingCollectionInterface;
use Illuminate\Support\Facades\Auth;

/**
 * Repository implementation for UserSetting data access.
 *
 * Handles interaction with the persistence layer (e.g. Eloquent models)
 * and returns domain-level entities via factories.
 *
 * Acts as a bridge between infrastructure and domain layers.
 */
class UserSettingRepository implements UserSettingInterface
{
    public function load(int $id, string $entityClass)  :UserSettingEntityInterface
    {
        return $entityClass::create(
                UserSetting::find($id)
            );
    }
//
//    function list(string $collectionClass) :UserSettingCollectionInterface
//    {
//        return $collectionClass::create(
//                UserSetting::all()
//            );
//    }

    public function getCurrentUserSetting(string $collectionClass): UserSettingCollectionInterface 
    {
        $records =  Auth::user()->userSetting;
        return $collectionClass::create( $records );
    }

    public function updateCurrentUserSetting(string $key, string $value): void
    {
        $userId = Auth::id();
        UserSetting::updateOrCreate(
            [
                UserSetting::TABLE_FIELD_USER_ID => $userId,
                UserSetting::TABLE_FIELD_KEY => $key,
            ],
            [
                UserSetting::TABLE_FIELD_VALUE => $value
            ] 
        );
    }
}
