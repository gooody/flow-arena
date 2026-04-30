<?php

namespace Modules\Users\UseCases;
use App\Common\Base\UseCases\AbstractUseCase;
use App\Infrastructure\User\Contracts\UserInterface;	 
use Modules\Users\Domain\Factories\UsersLoadEntityFactory;
use Modules\Users\Domain\Entities\UsersLoadEntity;

/**
 * Class UsersLoadUseCase
 * @package Modules\Users
 *
 * @property UserInterface $repository,
 */
class UsersLoadUseCase extends AbstractUseCase
{
    public function __construct(
        private UserInterface $repository,
    )
    { }

    /**
     * @return UsersLoadEntity
     */
    public function execute(int $userId): UsersLoadEntity
    {
        return $this->repository->load($userId, UsersLoadEntityFactory::class);
    }
}
