<?php

namespace Modules\Automations\Domain\Entities;
use App\Core\Contracts\AddOn\Entities\AddOnEntityInterface;

/**
 * Class AutomationsCreateAddOnEntity
 * @package Modules\Automations
 * @property string $alias
 * 
 */
class AutomationsCreateAddOnEntity implements AddOnEntityInterface
{
    function __construct(
        private string $alias      
    )
    { }

    /**
     * Getter for $alias 
     * @return string
     */
    public function getAlias(): string 
	{
        return $this->alias;
    }

}
