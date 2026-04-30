<?php

namespace Modules\Users\UseCases;
use App\Common\Base\UseCases\AbstractUseCase;
use \App\Infrastructure\UserGroup\Contracts\UserGroupInterface;	 
use Modules\Users\Domain\Entities\UsersAccessGroupsCollection;
use Modules\Users\Domain\Factories\UsersAccessGroupsCollectionFactory;

/**
 * Class UsersAccessGroupsUseCase
 * @package Modules\Users
 *
 * @property  UserGroupInterface $repository,
 */
class UsersAccessGroupsUseCase extends AbstractUseCase
{
    public function __construct( 
			private UserGroupInterface $repository,
	)
    { }

    /**
     * @return UsersAccessGroupsCollection
     */
    public function execute(): UsersAccessGroupsCollection
    {
        return $this->repository->list(UsersAccessGroupsCollectionFactory::class);
    }
    
}
