<?php

namespace Modules\AddOns\Domain\Entities;
use App\Core\Contracts\AddOn\Entities\AddOnEntityInterface;

/**
 * Class AddOnsLoadEntity
 * @package Modules\AddOns
 * @property int $id
 * @property string $alias
 * @property string $title
 * @property int $status
 * @property string $language
 * @property string $description
 * @property string $version
 * @property string $createdAt
 * @property string $updatedAt
 */
class AddOnsLoadEntity implements AddOnEntityInterface
{
    function __construct(
        private int $id,
        private string $alias,
        private string $title,
        private int $status,
        private string $language,
        private string $description,
        private string $version,
        private string $createdAt,
        private string $updatedAt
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
     * Getter for $language 
     * @return string
     */
    public function getLanguage(): string 
	{
        return $this->language;
    }

    /**
     * Getter for $description 
     * @return string
     */
    public function getDescription(): string 
	{
        return $this->description;
    }

    /**
     * Getter for $version 
     * @return string
     */
    public function getVersion(): string 
	{
        return $this->version;
    }

    /**
     * Getter for $createdAt 
     * @return string
     */
    public function getCreatedAt(): string 
	{
        return $this->createdAt;
    }

    /**
     * Getter for $updatedAt 
     * @return string
     */
    public function getUpdatedAt(): string 
	{
        return $this->updatedAt;
    }
}

