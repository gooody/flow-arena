<?php

namespace App\Core\Contracts\AutomationAddOnOption\Factories;
use App\Core\Contracts\AutomationAddOnOption\Entities\AutomationAddOnOptionEntityInterface;

/**
 * Factory contract for creating AutomationAddOnOptionEntity instances.
 */
interface AutomationAddOnOptionEntityFactoryInterface 
{
    static function create($entity): AutomationAddOnOptionEntityInterface;
}
