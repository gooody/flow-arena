<?php

namespace App\Core\Contracts\AddOn\Factories;
use App\Core\Contracts\AddOn\Entities\AddOnEntityInterface;

/**
 * Factory contract for creating AddOnEntity instances.
 */
interface AddOnEntityFactoryInterface 
{
    static function create($entity): AddOnEntityInterface;
}
