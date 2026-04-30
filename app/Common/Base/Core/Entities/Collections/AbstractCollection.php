<?php

namespace App\Common\Base\Core\Entities\Collections;

use Illuminate\Support\Collection;

abstract class AbstractCollection extends Collection
{
    abstract protected function getType(): string;
}

