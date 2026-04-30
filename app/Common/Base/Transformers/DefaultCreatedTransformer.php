<?php

namespace App\Common\Base\Transformers;

class DefaultCreatedTransformer extends AbstractTransformer
{
    protected function transform() {
        return [
            'created'=>true,
        ];
    }
}
