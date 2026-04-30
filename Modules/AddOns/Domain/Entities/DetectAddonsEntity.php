<?php

namespace Modules\AddOns\Domain\Entities;
use App\Core\Contracts\AddOn\Entities\AddOnEntityInterface;

/**
 * Class DetectAddonsEntity
 * @package Modules\AddOns
 * @property string $id
 * @property string $version
 * @property int $status
 * @property string $alias
 * @property string $blockType
 * @property string $title
 * @property string $description
 * @property string $language
 */
class DetectAddonsEntity implements AddOnEntityInterface
{
    function __construct(
        private int|null $id = null,
        private string $version = '',
        private int|null $status = null,
        private string $alias = '',
        private string $blockType = '',
        private string $title = '',
        private string $description = '',
        private string $language = ''
    )
    {}

    /**
     * Getter for $id 
     * @return int|null
     */
    public function getId(): int|null 
	{
        return $this->id;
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
     * Setter for $version 
     * @return self
     */
    public function setVersion(string $version): self
	{
        $this->version = $version;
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
     * @return self
     */
    public function setStatus(int $status): self
	{
        $this->status = $status;
        return $this;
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
     * Setter for $alias 
     * @return self
     */
    public function setAlias(string $alias): self
	{
        $this->alias = $alias;
        return $this;
    }

    /**
     * Getter for $blockType 
     * @return string
     */
    public function getBlockType(): string 
	{
        return $this->blockType;
    }

    /**
     * Setter for $blockType 
     * @return self
     */
    public function setBlockType(string $blockType): self
	{
        $this->blockType = $blockType;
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
     * Getter for $description 
     * @return string
     */
    public function getDescription(): string 
	{
        return $this->description;
    }

    /**
     * Setter for $description 
     * @return self
     */
    public function setDescription(string $description): self
	{
        $this->description = $description;
        return $this;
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
     * Setter for $language 
     * @return self
     */
    public function setLanguage(string $language): self
	{
        $this->language = $language;
        return $this;
    }
}

