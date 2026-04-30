<?php

namespace Modules\WorkflowEngine\Data\Factories;
use Modules\WorkflowEngine\Data\Context\StepProcessingContext;
use App\Common\AddOns\Contracts\StepProcessingContextInterface;
use App\Common\AddOns\Contracts\WorkflowEventBus;
use Modules\WorkflowEngine\Domain\Entities\WorkflowAutomationAddOnEntity;

class StepProcessingContextFactory
{
    public function create(
        WorkflowEventBus $bus,
        WorkflowAutomationAddOnEntity $automationAddOn,
        array $expansionPoints, 
        array $data     
    ) :StepProcessingContextInterface
    {
        return new StepProcessingContext(
            $bus,
            $automationAddOn,
            $expansionPoints, 
            $data     
        );
    }
}

