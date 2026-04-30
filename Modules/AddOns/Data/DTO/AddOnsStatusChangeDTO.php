<?php

namespace Modules\AddOns\Data\DTO;

use App\Common\Base\Data\DTO\AbstractDTO;

/**
 * Class AddOnsStatusChangeDTO
 * @package Modules\AddOns
 * @property string $status
 */
class AddOnsStatusChangeDTO extends AbstractDTO
{
    public function __construct(
        private string $status
    )
    { }

    /**
     * Getter for $status 
     * @return string
     */
    public function getStatus(): string
    {
        return $this->status;
    }
}
