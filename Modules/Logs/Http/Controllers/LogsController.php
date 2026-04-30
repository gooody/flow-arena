<?php

namespace Modules\Logs\Http\Controllers;

use App\Common\Base\Http\Controllers\Controller;
use Modules\Logs\Data\Transformers\LogsListTransformer;
use Modules\Logs\UseCases\LogsListUseCase;

class LogsController extends Controller
{
    /**
    * Load a listing of logs
    * @url /api/log/list
    * @method GET
    * @routeName api.log.list
    * @param LogsListUseCase $useCase
    */
    public function list(LogsListUseCase $useCase)
    {
        try {
            $useCaseResult = $useCase->execute();
            $result = (new LogsListTransformer($useCaseResult))->jsonResponse();

            return $this->successJsonResponse($result);
        } catch (\Throwable $exception) {
            $response = $this->failureJsonResponse($exception->getMessage());
        }

        return $response;
    }

}
