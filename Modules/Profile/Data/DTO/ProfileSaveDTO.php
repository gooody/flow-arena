<?php
namespace Modules\Profile\Data\DTO;

use App\Common\Base\Data\DTO\AbstractDTO;

/**
 * Class ProfileSaveDTO
 * @package Modules\Profile
 * @property  $string $name
 * @property  $string $lastName
 * @property  $string $password
 */
class ProfileSaveDTO extends AbstractDTO
{
    public function __construct( 
			private string $name, 
			private string $lastName, 
			//private string $active, 
			private string|null $password = null
	)
    { }

    /**
     * Getter for $name 
     * @return string
     */
    public function getName():string 
	{
        return $this->name;
    }

    /**
     * Getter for $lastName 
     * @return string
     */
    public function getLastName():string 
	{
        return $this->lastName;
    }

    // /**
    //  * Getter for $active 
    //  * @return string
    //  */
    // public function getActive():string 
	// {
    //     return $this->active;
    // }    

    /**
     * Сhecks if $password is not empty
     * @return bool
     */
    public function isPassword():bool
	{
        return !!$this->password;
    }
    
    /**
     * Getter for $password 
     * @return string
     */
    public function getPassword():string|null
	{
        return $this->password;
    }
}

