<?php

namespace App\Core\Contracts\AutomationExpansionPoint\Factories;
use App\Core\Contracts\AutomationExpansionPoint\Entities\AutomationExpansionPointEntityInterface;

/**
 * Factory contract for creating AutomationExpansionPointEntity instances.
 */
interface AutomationExpansionPointEntityFactoryInterface 
{
    static function create($entity): AutomationExpansionPointEntityInterface;
}
