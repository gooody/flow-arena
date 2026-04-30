<?php

namespace Modules\Logs\Domain\Entities;
use App\Core\Contracts\Log\Entities\LogCollectionInterface;
use Illuminate\Support\Collection;

/**
 * Class LogsListCollection
 * @package Modules\Logs
 * 
 */
class LogsListCollection extends Collection implements LogCollectionInterface
{

}
