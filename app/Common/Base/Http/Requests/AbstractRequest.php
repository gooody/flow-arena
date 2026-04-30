<?php

namespace App\Common\Base\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

abstract class AbstractRequest extends FormRequest
{
    private $_allJsonParams = null;

    abstract public function rules(): array;
    

    protected function jsonParam(string $fieldName): mixed
    {
        if (is_null($this->_allJsonParams)) {
            $this->_allJsonParams = (object) $this->json()->all();
        }
        return $this->_allJsonParams -> $fieldName;
    }
}