<?php

namespace App\Core\Contracts\AutomationAddOn\Factories;
use App\Core\Contracts\AutomationAddOn\Entities\AutomationAddOnCollectionInterface;

/**
 * Factory contract for creating collections of AutomationAddOn entities.
 */
interface AutomationAddOnCollectionFactoryInterface 
{
    static function create(iterable $collection) : AutomationAddOnCollectionInterface;
}
