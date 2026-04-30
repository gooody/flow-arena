<?php

namespace App\Core\Contracts\AutomationAddOn\Factories;
use App\Core\Contracts\AutomationAddOn\Entities\AutomationAddOnEntityInterface;

/**
 * Factory contract for creating AutomationAddOnEntity instances.
 */
interface AutomationAddOnEntityFactoryInterface 
{
    static function create($entity): AutomationAddOnEntityInterface;
}
