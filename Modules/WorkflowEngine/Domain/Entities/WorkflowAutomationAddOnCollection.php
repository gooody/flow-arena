<?php

namespace Modules\WorkflowEngine\Domain\Entities;
use App\Core\Contracts\AutomationAddOn\Entities\AutomationAddOnCollectionInterface;
use Illuminate\Support\Collection;

/**
 * Class WorkflowAutomationAddOnCollection
 * @package Modules\WorkflowEngine
 * 
 */
class WorkflowAutomationAddOnCollection extends Collection implements AutomationAddOnCollectionInterface
{

}
