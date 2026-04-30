<?php

namespace Modules\Logs\Data\Transformers;

use App\Common\Base\Transformers\AbstractTransformer;
use Modules\Logs\Domain\Entities\LogsListCollection;

/**
 * Class LogsListTransformer
 * @package Modules\Logs
 *
 * @property  LogsListCollection $logsListCollection
 */
class LogsListTransformer extends AbstractTransformer
{
    public function __construct(
        private LogsListCollection $logsListCollection
    )
    { }

    protected function transform(): array
    {
        $logs = [];
        foreach($this->logsListCollection AS $log) {
            $logs[] =  [ 
                'id' => $log->getId(), 
                'status'=> $log->getStatus(), 
                'date' => 	$log->getCreatedAt(), 
                'automationTitle' => $log->getAutomationTitle(), 
                'message' => $log->getMessage(),
            ];
        }

        return [
            "list" => $logs,
        ];
    }
}
