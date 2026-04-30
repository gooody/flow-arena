<?php

namespace Modules\Automations\Domain\Entities;
use App\Core\Contracts\Automation\Entities\AutomationEntityInterface;

/**
 * Class AutomationsUpdateEntity
 * @package Modules\Automations
 * @property  int $id
 * @property  string $title
 * @property  int $status
 */
class AutomationsUpdateEntity implements AutomationEntityInterface
{
    function __construct(
        private int $id,
        private string $title,
        private int $status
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
     * @return self
     */
    public function setId(int $id): self
	{
        $this->id = $id;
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
     * @return self
     */
    public function setTitle(string $title): self
	{
        $this->title = $title;
        return $this;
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
     * Setter for $status 
     * @return self
     */
    public function setStatus(int $status): self
	{
        $this->status = $status;
        return $this;
    }
}

