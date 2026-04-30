<?php

namespace App\Common\Base\Transformers;

class DefaultSavedTransformer extends AbstractTransformer
{
    protected function transform() {
        return [
            'saved'=>true,
        ];
    }
}
