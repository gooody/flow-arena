<?php

namespace App\Common\Base\Transformers;

class DefaultDeletedTransformer extends AbstractTransformer
{
    protected function transform() {
        return [
            'deleted'=>true,
        ];
    }
}
