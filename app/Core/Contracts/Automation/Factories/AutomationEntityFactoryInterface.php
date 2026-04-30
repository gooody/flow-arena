<?php

namespace App\Core\Contracts\Automation\Factories;
use App\Core\Contracts\Automation\Entities\AutomationEntityInterface;

/**
 * Factory contract for creating AutomationEntity instances.
 */
interface AutomationEntityFactoryInterface 
{
    static function create($entity): AutomationEntityInterface;
}
