<?php

namespace App\Core\Contracts\Log\Factories;
use App\Core\Contracts\Log\Entities\LogEntityInterface;

/**
 * Factory contract for creating LogEntity instances.
 */
interface LogEntityFactoryInterface 
{
    static function create($entity): LogEntityInterface;
}
