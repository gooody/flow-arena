<?php

namespace App\Common\Base\Transformers;

class DefaultUpdatedTransformer extends AbstractTransformer
{
    protected function transform() {
        return [
            'updated'=>true,
        ];
    }
}
