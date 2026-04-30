<?php

namespace App\Core\Contracts\AutomationAddOnOption\Factories;
use App\Core\Contracts\AutomationAddOnOption\Entities\AutomationAddOnOptionCollectionInterface;

/**
 * Factory contract for creating collections of AutomationAddOnOption entities.
 */
interface AutomationAddOnOptionCollectionFactoryInterface 
{
    static function create(iterable $collection) : AutomationAddOnOptionCollectionInterface;
}
