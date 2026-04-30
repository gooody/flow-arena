<?php

namespace Modules\WorkflowEngine\Domain\Entities;
use App\Core\Contracts\Log\Entities\LogEntityInterface;

/**
 * Class WorkflowRunnerAddLogEntity
 * @package Modules\WorkflowEngine
 * @property  int $automationId
 * @property  string $automationTitle
 * @property  string $message
 * 
 */
class WorkflowRunnerAddLogEntity implements LogEntityInterface
{
    function __construct(
        private int $automationId,
        private string $automationTitle,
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
     * Getter for $message 
     * @return string
     */
    public function getMessage(): string 
	{
        return $this->message;
    }

}
