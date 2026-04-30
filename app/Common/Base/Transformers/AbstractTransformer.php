<?php

namespace App\Common\Base\Transformers;

abstract class AbstractTransformer
{
    public function jsonResponse() 
    {
        return $this->transform();
        //return response()
        //    ->json(  $this->transform() );
    }
    
    public function toArray():array
    {
        return $this->transform();
        //return response()
        //    ->json(  $this->transform() );
    }

    public function toString():string 
    {
        return $this->transform();
    }
    
    abstract protected function transform();
}
