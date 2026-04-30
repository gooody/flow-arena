<?php

namespace App\Infrastructure\AddOn\Contracts;

use App\Core\Models\AddOn;
use App\Core\Contracts\AddOn\Entities\AddOnEntityInterface;
use App\Core\Contracts\AddOn\Entities\AddOnCollectionInterface;

/**
 * Infrastructure contract for accessing AddOn data.
 *
 * Defines methods for retrieving and persisting AddOn relations
 * from the data source (e.g. database, external API).
 *
 * Implemented by repositories.
 */
interface AddOnInterface 
{
    public function list(string $resultClass) : AddOnCollectionInterface;

    public function save(AddOnEntityInterface $addOnEntity) : void;

    public function load(int $id, string $resultClass) : AddOnEntityInterface;
    
    public function getAddOns(string $collectionClass): AddOnCollectionInterface;

    public function getAvailableUserAddOnList(int $userId, string $collectionClass): AddOnCollectionInterface;

    public function getAvailableAddOns(string $collectionClass): AddOnCollectionInterface;

    public function changeStatus(int $id, int $status): void;

    
}
