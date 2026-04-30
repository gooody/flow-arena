<?php

namespace App\Infrastructure\Log\Repositories;

use App\Infrastructure\Log\Contracts\LogInterface;
use App\Core\Models\Log;
use App\Core\Enums\LogStatus;
use App\Core\Contracts\Log\Entities\LogEntityInterface;
use App\Core\Contracts\Log\Entities\LogCollectionInterface;

/**
 * Repository implementation for Log data access.
 *
 * Handles interaction with the persistence layer (e.g. Eloquent models)
 * and returns domain-level entities via factories.
 *
 * Acts as a bridge between infrastructure and domain layers.
 */
class LogRepository implements LogInterface
{
    function getLogs(string $collectionClass) : LogCollectionInterface
    {
		// TODO:: add filters
        
        return $collectionClass::create(
            Log::all()
        );
    }


    function addError(LogEntityInterface $logData)
    {
        Log::create([
            Log::TABLE_FIELD_STATUS => LogStatus::LOG_STATUS_ERROR,
            Log::TABLE_FIELD_AUTOMATION_ID =>  $logData->getAutomationId(),
            Log::TABLE_FIELD_AUTOMATION_TITLE =>  $logData->getAutomationTitle(),
            Log::TABLE_FIELD_MESSAGE =>  $logData->getMessage(),
            Log::TABLE_FIELD_CREATED_AT =>  date(''),
        ]);
    }

    function addStepError(LogEntityInterface $logData)
    {
        Log::create([
            Log::TABLE_FIELD_STATUS => LogStatus::LOG_STATUS_ERROR,
            Log::TABLE_FIELD_AUTOMATION_ID =>  $logData->getAutomationId(),
            Log::TABLE_FIELD_AUTOMATION_TITLE =>  $logData->getAutomationTitle(),
            Log::TABLE_FIELD_AUTOMATION_ADD_ON_ID =>  $logData->getAutomationAddOnId(),
            Log::TABLE_FIELD_MESSAGE =>  $logData->getMessage(),
            Log::TABLE_FIELD_DATA =>  $logData->getData(),
        ]);        
    }


    function addSussess(LogEntityInterface $logData)
    {
        Log::create([
            Log::TABLE_FIELD_STATUS => LogStatus::LOG_STATUS_SUCCESS,
            Log::TABLE_FIELD_AUTOMATION_ID =>  $logData->getAutomationId(),
            Log::TABLE_FIELD_AUTOMATION_TITLE =>  $logData->getAutomationTitle(),
            Log::TABLE_FIELD_MESSAGE =>  $logData->getMessage(),
            Log::TABLE_FIELD_CREATED_AT =>  date(''),
        ]);
    }

    

}
