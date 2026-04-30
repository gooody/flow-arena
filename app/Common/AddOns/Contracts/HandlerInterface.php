<?php

//namespace Modules\WorkflowEngine\Contracts;
namespace App\Common\AddOns\Contracts;
use App\Common\AddOns\Contracts\StepProcessingContextInterface;

interface HandlerInterface {
    public function execute(StepProcessingContextInterface $stepProcessingContext): void;
}



