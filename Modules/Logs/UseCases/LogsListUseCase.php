<?php

namespace Modules\Logs\UseCases;
use App\Common\Base\UseCases\AbstractUseCase;
use App\Infrastructure\Log\Contracts\LogInterface;	 
use Modules\Logs\Domain\Factories\LogsListCollectionFactory;
use Modules\Logs\Domain\Entities\LogsListCollection;

/**
 * Class LogsListUseCase
 * @package Modules\Logs
 * @property  LogInterface $repository
 */
class LogsListUseCase extends AbstractUseCase
{
    public function __construct( 
			private LogInterface $repository,
	)
    { }

    /**
     * @return LogsListCollection
     */
    public function execute(): LogsListCollection
    {
        return $this->repository->getLogs(LogsListCollectionFactory::class);
    }
    
}
