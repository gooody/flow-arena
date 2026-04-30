<?php

namespace Modules\WorkflowEngine\Domain\Entities;
use App\Core\Contracts\Automation\Entities\AutomationEntityInterface;

/**
 * Class BootAddonsEntity
 * @package Modules\WorkflowEngine
 * @property  int $id
 * @property  string $title
 * @property  string $uniqid
 * @property  int $status
 * @property  string $add_on_alias
 * @property  array $initial_automation_add_on_options
 */
class BootAddonsEntity implements AutomationEntityInterface
{
    function __construct(
        private int $id,
        private string $title,
        private string $uniqid,
        private int $status,
        private string $add_on_alias,
        private array $initial_automation_add_on_options     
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
     * Getter for $title 
     * @return string
     */
    public function getTitle(): string 
	{
        return $this->title;
    }

    /**
     * Getter for $uniqid 
     * @return string
     */
    public function getUniqid(): string 
	{
        return $this->uniqid;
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
     * Getter for $add_on_alias 
     * @return string
     */
    public function getAddOnAlias(): string 
	{
        return $this->add_on_alias;
    }

    /**
     * Getter for $initial_automation_add_on_options 
     * @return array
     */
    public function getInitialAutomationAddOnOptions(): array 
	{
        return $this->initial_automation_add_on_options;
    }
}

