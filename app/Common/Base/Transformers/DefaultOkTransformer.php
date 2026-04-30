<?php

namespace App\Common\Base\Transformers;

class DefaultOkTransformer extends AbstractTransformer
{
    protected function transform() {
        return [
            'ok'=>true,
        ];
    }
}
