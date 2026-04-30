<?php

namespace Modules\Users\Data\Transformers;

use App\Common\Base\Transformers\AbstractTransformer;
use Modules\Users\Domain\Entities\UsersListCollection;

/**
 * Class UsersListTransformer
 * @package Modules\Users
 *
 * @property  UsersListCollection $usersListCollection
 */
class UsersListTransformer extends AbstractTransformer
{
    public function __construct(
        private UsersListCollection $usersListCollection
    )
    { }

    protected function transform(): array
    {
        $list = [];
        foreach ($this->usersListCollection AS $user) {
            $list[] = [ 
                'id' => $user->getId(),
                'name' => $user->getName(),
                'lastName' => $user->getLastName(),
                'email' => $user->getEmail(),
            ];
        }

        return [
            "list" => $list
        ];
    }
}
