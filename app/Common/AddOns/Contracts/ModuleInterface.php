<?php

//namespace FlowArenaModule\AddonCommon\Contracts;
namespace App\Common\AddOns\Contracts;


interface ModuleInterface
{
    public function isAddon():bool;

    public function getAlias(): string;
    
    public function getTitle():string;
    
    public function getDescription():string;

    public function getLanguage():string;

    public function getFrontServiceProvider():string|null;
    public function getFrontAbstracts():array|null;
    public function getFrontTypes():array|null;
    public function getFrontMiscellaneous():array|null;

}
