<?php

namespace Modules\WorkflowEngine\Domain\Entities;
use App\Core\Contracts\AutomationExpansionPoint\Entities\AutomationExpansionPointCollectionInterface;
use Illuminate\Support\Collection;

/**
 * Class WorkflowAutomationExpansionPointCollection
 * @package Modules\WorkflowEngine
 * 
 */
class WorkflowAutomationExpansionPointCollection extends Collection implements AutomationExpansionPointCollectionInterface
{

}
