<?php

namespace Modules\Profile\Data\Transformers;

use App\Common\Base\Transformers\AbstractTransformer;
use Modules\Profile\Domain\Entities\ProfileSaveEntity;

/**
 * Class ProfileLoadTransformer
 * @package Modules\Profile
 * @property  ProfileSaveEntity $user
 */
class ProfileLoadTransformer extends AbstractTransformer
{

    public function __construct( 
		private ProfileSaveEntity $_user 
	)
    { }

    protected function transform(): array
    {
        return [
            "user" => [
                'name' => $this->_user->getName(),
                'lastName' => $this->_user->getLastName(),
                'email' => $this->_user->getEmail(),
            ]
        ];
    }
}
