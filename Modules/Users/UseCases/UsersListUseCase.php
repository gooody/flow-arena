<?php

namespace Modules\Users\UseCases;
use App\Common\Base\UseCases\AbstractUseCase;
use App\Infrastructure\User\Contracts\UserInterface;
use Modules\Users\Domain\Factories\UsersListCollectionFactory;
use Modules\Users\Domain\Entities\UsersListCollection;

/**
 * Class UsersListUseCase
 * @package Modules\Users
 *
 * @property UserInterface $repository
 */
class UsersListUseCase extends AbstractUseCase
{
    public function __construct(
        private UserInterface $repository,
    )
    { }

    /**
     * @return UsersListCollection
     */
    public function execute(): UsersListCollection
    {
        return $this->repository->list(UsersListCollectionFactory::class);
    }
}
