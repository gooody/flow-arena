<?php 

namespace App\Infrastructure\Log\Contracts;

use App\Core\Models\Log;
use App\Core\Contracts\Log\Entities\LogEntityInterface;
use App\Core\Contracts\Log\Entities\LogCollectionInterface;

/**
 * Infrastructure contract for accessing Log data.
 *
 * Defines methods for retrieving and persisting Log relations
 * from the data source (e.g. database, external API).
 *
 * Implemented by repositories.
 */
interface LogInterface 
{
    function getLogs(string $resultClass) : LogCollectionInterface;


    function addError(LogEntityInterface $logData);

    function addStepError(LogEntityInterface $logData);

     function addSussess(LogEntityInterface $logData);

}
