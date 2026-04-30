<?php

namespace Modules\Profile\Domain\Factories;
use App\Core\Contracts\User\Factories\UserEntityFactoryInterface;
use Modules\Profile\Domain\Entities\ProfileSaveEntity;

/**
 * Class ProfileSaveEntityFactory
 * @package Modules\Profile
 */
class ProfileSaveEntityFactory implements UserEntityFactoryInterface
{
    /**
     * @param $entity
     * @return ProfileSaveEntity
     */
    static function create($entity): ProfileSaveEntity
    {
        return new ProfileSaveEntity(
            $entity->id,
            $entity->name,
            $entity->last_name,
            $entity->email,
            $entity->password,
        );
    }
}

