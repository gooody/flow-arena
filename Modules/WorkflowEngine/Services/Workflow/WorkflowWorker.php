<?php

namespace Modules\WorkflowEngine\Services\Workflow;

class WorkflowWorker {
    private WorkflowManager $manager;

    public function __construct(WorkflowManager $manager)
    {
        $this->manager = $manager;
    }

    public function handle(array $payload): void {
        $step = $payload['step'];
        $context = $payload['context'];

        $this->manager->executeStep($step, $context);
    }
}


