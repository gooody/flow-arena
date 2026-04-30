<?php

namespace App\Core\Contracts\Automation\Factories;
use App\Core\Contracts\Automation\Entities\AutomationCollectionInterface;

/**
 * Factory contract for creating collections of Automation entities.
 */
interface AutomationCollectionFactoryInterface 
{
    static function create(iterable $collection) : AutomationCollectionInterface;
}
