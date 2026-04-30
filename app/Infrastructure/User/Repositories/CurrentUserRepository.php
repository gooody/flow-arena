<?php

namespace App\Infrastructure\User\Repositories;

use App\Infrastructure\User\Contracts\CurrentUserInterface;
use App\Core\Models\User;
use App\Core\Contracts\User\Entities\UserEntityInterface;
use App\Core\Contracts\User\Entities\UserCollectionInterface;
use Illuminate\Support\Facades\Auth;

/**
 * Repository implementation for User data access.
 *
 * Handles interaction with the persistence layer (e.g. Eloquent models)
 * and returns domain-level entities via factories.
 *
 * Acts as a bridge between infrastructure and domain layers.
 */
class CurrentUserRepository implements CurrentUserInterface
{
    public function load(string $entityClass)  :UserEntityInterface
    {
        return $entityClass::create(
                Auth::user()
            );
    }

    public function save(UserEntityInterface $userEntity): void
    {
        $user = Auth::user();

        $user->name = $userEntity->getName();
        $user->last_name = $userEntity->getLastName();
        
        if ( !is_null($userEntity->getPassword()) ) {
            $user->password = $userEntity->getPassword();
        }
        $user->save();
    }
}
