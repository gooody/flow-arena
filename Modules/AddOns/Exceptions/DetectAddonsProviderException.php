<?php
namespace Modules\AddOns\Exceptions;



class DetectAddonsProviderException extends \Exception
{
    protected $message = '';

    function __construct (
        private string $moduleName
    ){
        $this->message = 'Problem with the initialization of the provider of the "'.$this->moduleName.'" module';    
    }

}