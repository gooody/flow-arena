<?php

namespace App\Common\Base\Transformers;

class DefaultChangedTransformer extends AbstractTransformer
{
    protected function transform() {
        return [
            'changed'=>true,
        ];
    }
}
