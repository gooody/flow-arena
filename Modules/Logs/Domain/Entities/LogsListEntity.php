<?php

namespace Modules\Logs\Domain\Entities;
use App\Core\Contracts\Log\Entities\LogEntityInterface;

/**
 * Class LogsListEntity
 * @package Modules\Logs
 * @property int $id
 * @property int $status
 * @property string $automationTitle
 * @property string $message
 * @property string $createdAt
 */
class LogsListEntity implements LogEntityInterface
{
    function __construct(
        private int $id,
        private int $status,
        private string $automationTitle,
        private string $message,
        private string $createdAt
    )
    {}

    /**
     * Getter for $id 
     * @return int
     */
    public function getId(): int 
	{
        return $this->id;
    }

    /**
     * Getter for $status 
     * @return int
     */
    public function getStatus(): int 
	{
        return $this->status;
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

    /**
     * Getter for $createdAt 
     * @return string
     */
    public function getCreatedAt(): string 
	{
        return $this->createdAt;
    }
}
