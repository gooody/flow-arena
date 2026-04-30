<?php

namespace Modules\AddOns\Domain\Entities;
use App\Core\Contracts\AddOn\Entities\AddOnEntityInterface;

/**
 * Class AddOnsListEntity
 * @package Modules\AddOns
 * @property int $id
 * @property string $alias
 * @property string $title
 * @property int $status
 * @property string $description
 */
class AddOnsListEntity implements AddOnEntityInterface
{
    function __construct(
        private int $id,
        private string $alias,
        private string $title,
        private int $status,
        private string $description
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
     * Getter for $alias 
     * @return string
     */
    public function getAlias(): string 
	{
        return $this->alias;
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
     * Getter for $status 
     * @return int
     */
    public function getStatus(): int 
	{
        return $this->status;
    }

    /**
     * Getter for $description 
     * @return string
     */
    public function getDescription(): string 
	{
        return $this->description;
    }
}
