<?php

namespace Modules\Automations\Domain\Entities;
use App\Core\Contracts\Automation\Entities\AutomationEntityInterface;

/**
 * Class AutomationsCreateEntity
 * @package Modules\Automations
 * @property  int $userId
 * @property  string $title
 * @property  int $status
 * @property  string $addOnAlias
 * @property  int|null $initialAutomationAddOnId
 */
class AutomationsCreateEntity implements AutomationEntityInterface
{
    private $id;

    function __construct(
        private int $userId,
        private string $title,
        private string $addOnAlias,
        private ?int $status = null,
        private ?int $initialAutomationAddOnId = null
    )
    { }

    /**
     * Getter for $id 
     * @return int
     */
    public function getId(): int 
	{
        return $this->id;
    }

    /**
     * Setter for $id 
     * @param int $id
     * @return self
     */
    public function setId(int $id): self
	{
        $this->id = $id;
        return $this;
    }


    /**
     * Getter for $userId 
     * @return int
     */
    public function getUserId(): int 
	{
        return $this->userId;
    }

    /**
     * Setter for $userId 
     * @param int $userId
     * @return self
     */
    public function setUserId(int $userId): self
	{
        $this->userId = $userId;
        return $this;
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
     * Setter for $title 
     * @param string $title
     * @return self
     */
    public function setTitle(string $title): self
	{
        $this->title = $title;
        return $this;
    }

    /**
     * Getter for $status 
     * @return int|null
     */
    public function getStatus(): int|null 
	{
        return $this->status;
    }

    /**
     * Setter for $status 
     * @param int|null $status
     * @return self
     */
    public function setStatus(int|null $status): self
	{
        $this->status = $status;
        return $this;
    }

    /**
     * Getter for $addOnAlias 
     * @return string
     */
    public function getAddOnAlias(): string 
	{
        return $this->addOnAlias;
    }

    /**
     * Setter for $addOnAlias 
     * @param string $addOnAlias
     * @return self
     */
    public function setAddOnAlias(string $addOnAlias): self
	{
        $this->addOnAlias = $addOnAlias;
        return $this;
    }

    /**
     * Getter for $initialAutomationAddOnId 
     * @return int|null
     */
    public function getInitialAutomationAddOnId(): ?int 
	{
        return $this->initialAutomationAddOnId;
    }

    /**
     * Setter for $initialAutomationAddOnId 
     * @param int|null $initialAutomationAddOnId
     * @return self
     */
    public function setInitialAutomationAddOnId(?int $initialAutomationAddOnId): self
	{
        $this->initialAutomationAddOnId = $initialAutomationAddOnId;
        return $this;
    }

}
