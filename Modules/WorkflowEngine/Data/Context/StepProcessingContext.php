<?php

namespace Modules\WorkflowEngine\Data\Context;
use App\Common\AddOns\Contracts\StepProcessingContextInterface;
use App\Common\AddOns\Contracts\WorkflowEventBus;
use Modules\WorkflowEngine\Domain\Entities\WorkflowAutomationAddOnEntity;

class StepProcessingContext implements StepProcessingContextInterface
{
    public function __construct(
        private WorkflowEventBus $bus,
        private WorkflowAutomationAddOnEntity $automationAddOn,
        private array $expansionPoints, 
        private array $data  
    )
    {}

    public function getExpansionPoints() 
    {
        return $this->expansionPoints;
    }

    public function getData() 
    {
        return $this->data;
    }

    public function busPublish($data, $eventKey='default'):void
    {
        $this->bus->publish('workflow.step', [
            'step' => $this->expansionPoints[$eventKey]??null,
            'context' => $data
        ]);
    }


    private function unflatten(array $input): array
    {
        $result = [];

        foreach ($input as $key => $value) {
            $parts = explode('.', $key);
            $current = &$result;

            foreach ($parts as $part) {
                if (!isset($current[$part]) || !is_array($current[$part])) {
                    $current[$part] = [];
                }
                $current = &$current[$part];
            }

            $current = $value;
            unset($current);
        }
        return $result;
    }    


    public function getOptions() 
    {
        $flattenOptions = [];
        foreach($this->automationAddOn->getAutomationAddOnOption() AS $option)
        {
            $flattenOptions[$option->getOption()] = $option->getValue();
        }
        return $this->unflatten($flattenOptions);
    }

}

