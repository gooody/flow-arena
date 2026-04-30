<?php

namespace Modules\Users\Domain\Entities;
use App\Core\Contracts\User\Entities\UserCollectionInterface;
use Illuminate\Support\Collection;

/**
 * Class UsersListCollection
 * @package Modules\Users
 */
class UsersListCollection extends Collection implements UserCollectionInterface
{

}
