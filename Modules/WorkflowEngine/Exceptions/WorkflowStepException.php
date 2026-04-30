<?php

namespace Modules\WorkflowEngine\Exceptions;
use Modules\WorkflowEngine\Services\Workflow\Steps\Step;


class WorkflowStepException extends \Exception
{
    public function __construct(
        string $message,
        private Step $step,
        private mixed $stepData,
    ) {
        parent::__construct($message);
    }

    function getStep() :Step {
        return $this->step;
    }

    function getStepData() :mixed {
        return $this->stepData;
    }

}