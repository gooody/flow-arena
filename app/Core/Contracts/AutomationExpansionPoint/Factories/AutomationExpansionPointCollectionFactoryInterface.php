<?php

namespace App\Core\Contracts\AutomationExpansionPoint\Factories;
use App\Core\Contracts\AutomationExpansionPoint\Entities\AutomationExpansionPointCollectionInterface;

/**
 * Factory contract for creating collections of AutomationExpansionPoint entities.
 */
interface AutomationExpansionPointCollectionFactoryInterface 
{
    static function create(iterable $collection) :AutomationExpansionPointCollectionInterface;
}
