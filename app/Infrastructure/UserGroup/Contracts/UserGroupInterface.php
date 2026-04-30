<?php

namespace App\Infrastructure\UserGroup\Contracts;

use App\Core\Models\UserGroup;
use App\Core\Contracts\UserGroup\Entities\UserGroupEntityInterface;
use App\Core\Contracts\UserGroup\Entities\UserGroupCollectionInterface;

/**
 * Infrastructure contract for accessing UserGroup data.
 *
 * Defines methods for retrieving and persisting UserGroup relations
 * from the data source (e.g. database, external API).
 *
 * Implemented by repositories.
 */
interface UserGroupInterface 
{
    function list(string $resultClass) : UserGroupCollectionInterface;

    function load(int $id, string $resultClass) : UserGroupEntityInterface;

    public function save(UserGroupEntityInterface $userGroupEntity): void;

    public function create(UserGroupEntityInterface $userGroupEntity): void;
}
