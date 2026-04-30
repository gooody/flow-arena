<?php

namespace App\Infrastructure\User\Contracts;

use App\Core\Models\User;
use App\Core\Contracts\User\Entities\UserEntityInterface;
use App\Core\Contracts\User\Entities\UserCollectionInterface;

/**
 * Infrastructure contract for accessing User data.
 *
 * Defines methods for retrieving and persisting User relations
 * from the data source (e.g. database, external API).
 *
 * Implemented by repositories.
 */
interface CurrentUserInterface 
{
    function load(string $resultClass) :UserEntityInterface;

    function save(UserEntityInterface $userEntity) :void;
}
