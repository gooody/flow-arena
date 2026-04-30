<?php

namespace App\Core\Contracts\Log\Factories;
use App\Core\Contracts\Log\Entities\LogCollectionInterface;

/**
 * Factory contract for creating collections of Log entities.
 */
interface LogCollectionFactoryInterface 
{
    static function create(iterable $collection) :LogCollectionInterface;
}
