<?php

namespace Modules\WorkflowEngine\Domain\Entities;
use App\Core\Contracts\Log\Entities\LogEntityInterface;

/**
 * Class WorkflowRunnerAddStepLogEntity
 * @package Modules\WorkflowEngine
 * @property  int $automationId
 * @property  string $automationTitle
 * @property  int $automationAddOnId
 * @property  mixed $data
 * @property  string $message
 */
class WorkflowRunnerAddStepLogEntity implements LogEntityInterface
{
    function __construct(
        private int $automationId,
        private string $automationTitle,
        private int $automationAddOnId,
        private mixed $data,
        private string $message
    )
    {}

    /**
     * Getter for $automationId 
     * @return int
     */
    public function getAutomationId(): int 
	{
        return $this->automationId;
    }

    /**
     * Getter for $automationTitle 
     * @return string
     */
    public function getAutomationTitle(): string
	{
        return $this->automationTitle;
    }

    /**
     * Getter for $automationAddOnId 
     * @return int
     */
    public function getAutomationAddOnId(): int 
	{
        return $this->automationAddOnId;
    }

    /**
     * Getter for $data 
     * @return mixed
     */
    public function getData(): mixed 
	{
        return $this->data;
    }

    /**
     * Getter for $message 
     * @return string
     */
    public function getMessage(): string 
	{
        return $this->message;
    }
}
