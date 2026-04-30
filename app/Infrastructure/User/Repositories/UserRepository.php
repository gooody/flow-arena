<?php

namespace App\Infrastructure\User\Repositories;

use App\Infrastructure\User\Contracts\UserInterface;
use App\Core\Models\User;
use App\Core\Contracts\User\Entities\UserEntityInterface;
use App\Core\Contracts\User\Entities\UserCollectionInterface;

/**
 * Repository implementation for User data access.
 *
 * Handles interaction with the persistence layer (e.g. Eloquent models)
 * and returns domain-level entities via factories.
 *
 * Acts as a bridge between infrastructure and domain layers.
 */
class UserRepository implements UserInterface
{
    function load(int $id, string $entityClass)  :UserEntityInterface
    {
        return $entityClass::create(
                User::find($id)
            );
    }

    function list(string $collectionClass) :UserCollectionInterface
    {
        return $collectionClass::create(
                User::all()
            );
    }

    function save(UserEntityInterface $userEntity) :void
    {
        User::where(User::TABLE_FIELD_ID, $userEntity->getId() ) -> update([
            User::TABLE_FIELD_NAME => $userEntity->getName(),
            User::TABLE_FIELD_ACTIVE => $userEntity->getActive(),
            User::TABLE_FIELD_LAST_NAME => $userEntity->getLastName(),
            ...(!is_null($userEntity->getPassword())
                ? [ User::TABLE_FIELD_PASSWORD => $userEntity->getPassword()]
                : []),
        ]);
    }


    function create(UserEntityInterface $userEntity) :void
    {
        $user = User::create([
            User::TABLE_FIELD_NAME => $userEntity->getName(),
            User::TABLE_FIELD_ACTIVE => (int)$userEntity->getActive(),
            User::TABLE_FIELD_LAST_NAME => $userEntity->getLastName(),
            User::TABLE_FIELD_EMAIL => $userEntity->getEmail(),
            User::TABLE_FIELD_PASSWORD => $userEntity->getPassword(),
        ]);
        $userEntity->setId($user->id);
    }
}
