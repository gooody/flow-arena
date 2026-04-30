<?php

namespace Modules\Automations\Domain\Entities;
use App\Core\Contracts\AddOn\Entities\AddOnEntityInterface;

/**
 * Class AutomationsAddonListEntity
 * @package Modules\Automations
 * @property  int $id
 * @property  string $title
 * @property  string $alias
 * @property  string $blockType
 */
class AutomationsAddonListEntity implements AddOnEntityInterface
{
    function __construct(
        private int $id,
        private string $title,
        private string $alias,
        private string $blockType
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
     * Getter for $title 
     * @return string
     */
    public function getTitle(): string 
	{
        return $this->title;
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
     * Getter for $blockType 
     * @return string
     */
    public function getBlockType(): string 
	{
        return $this->blockType;
    }
}
