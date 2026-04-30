<?php

namespace Modules\Logs\Domain\Factories;

use App\Core\Contracts\Log\Factories\LogEntityFactoryInterface;
use Modules\Logs\Domain\Entities\LogsListEntity;

/**
 * Class LogsListEntityFactory
 * @package Modules\Logs
 */
class LogsListEntityFactory implements LogEntityFactoryInterface
{
    /**
     * @param object $entity
     * @return LogsListEntity
     */
    static function create($entity): LogsListEntity
    {
        return new LogsListEntity(
            $entity->id,
            $entity->status,
            $entity->automation_title,
            $entity->message,
            $entity->created_at,
        );
    }
}
