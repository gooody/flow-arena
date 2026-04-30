<?php

namespace Modules\WorkflowEngine\Services\Workflow;

use Modules\WorkflowEngine\Services\Workflow\EventBus\SyncEventBus;
use Modules\WorkflowEngine\Services\Workflow\Steps\Step;
use Modules\WorkflowEngine\Exceptions\WorkflowStepException;

class WorkflowManager
{
    private array $steps = [];
    private SyncEventBus $bus;

    public function __construct()
    {
        $this->bus = new SyncEventBus();

        $worker = new WorkflowWorker($this);

        $this->bus->subscribe('workflow.step', [$worker, 'handle']);
    }

    public function addStep(string $stepName, Step $step): void 
    {
        $this->steps[$stepName] = $step;
    }

    public function execute(string $initialStepName): void 
    {
       $this->executeStep($initialStepName, []);
    }

    public function executeStep($stepName, $data): void 
    {
        if (empty($this->steps[$stepName])) {
            return;
        }

        try {
            $this->steps[$stepName]->execute($this->bus, $data);
        } catch (WorkflowStepException $e) {
            throw new WorkflowStepException($e->getMessage(), $e->getStep(), $e->getStepData());
        } catch (\Exception $e) {
            throw new WorkflowStepException($e->getMessage(), $this->steps[$stepName], $data);
        }
    }
}