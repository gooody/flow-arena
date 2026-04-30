<?php

namespace Modules\Automations\Http\Controllers;

use App\Common\Base\Http\Controllers\Controller;
use App\Common\Base\Transformers\DefaultDeletedTransformer;
use App\Common\Base\Transformers\DefaultChangedTransformer;
use App\Common\Base\Transformers\DefaultUpdatedTransformer;
use Modules\Automations\Data\Factories\AutomationsAddAddonDTOFactory;
use Modules\Automations\Data\Factories\AutomationsChangeAddonFormFieldDTOFactory;
use Modules\Automations\Data\Factories\AutomationsChangeAddonPositionDTOFactory;
use Modules\Automations\Data\Factories\AutomationsChangeExpansionPointPositionDTOFactory;
use Modules\Automations\Data\Factories\AutomationsCreateDTOFactory;
use Modules\Automations\Data\Factories\AutomationsUpdateDTOFactory;
use Modules\Automations\Data\Factories\AutomationsCreateExpansionPointDTOFactory;
use Modules\Automations\Data\Factories\AutomationsUpdateExpansionPointDTOFactory;
use Modules\Automations\Data\Transformers\AutomationsAddAddonTransformer;
use Modules\Automations\Data\Transformers\AutomationsAddonListTransformer;
use Modules\Automations\Data\Transformers\AutomationsCreateTransformer;
use Modules\Automations\Data\Transformers\AutomationsListTransformer;
use Modules\Automations\Data\Transformers\AutomationsLoadTransformer;
use Modules\Automations\Data\Transformers\AutomationsCreateExpansionPointTransformer;
use Modules\Automations\Http\Requests\AutomationsAddAddonRequest;
use Modules\Automations\Http\Requests\AutomationsChangeAddonFormFieldRequest;
use Modules\Automations\Http\Requests\AutomationsChangeAddonPositionRequest;
use Modules\Automations\Http\Requests\AutomationsChangeExpansionPointPositionRequest;
use Modules\Automations\Http\Requests\AutomationsCreateRequest;
use Modules\Automations\Http\Requests\AutomationsUpdateRequest;
use Modules\Automations\Http\Requests\AutomationsCreateExpansionPointRequest;
use Modules\Automations\Http\Requests\AutomationsUpdateExpansionPointRequest;
use Modules\Automations\UseCases\AutomationsAddAddonUseCase;
use Modules\Automations\UseCases\AutomationsAddonListUseCase;
use Modules\Automations\UseCases\AutomationsChangeAddonFormFieldUseCase;
use Modules\Automations\UseCases\AutomationsChangeAddonPositionUseCase;
use Modules\Automations\UseCases\AutomationsChangeExpansionPointPositionUseCase;
use Modules\Automations\UseCases\AutomationsCreateUseCase;
use Modules\Automations\UseCases\AutomationsDeleteAddonUseCase;
use Modules\Automations\UseCases\AutomationsListUseCase;
use Modules\Automations\UseCases\AutomationsLoadUseCase;
use Modules\Automations\UseCases\AutomationsUpdateUseCase;
use Modules\Automations\UseCases\AutomationsDeleteAddonFormFieldUseCase;
use Modules\Automations\UseCases\AutomationsCreateExpansionPointUseCase;
use Modules\Automations\UseCases\AutomationsDeleteExpansionPointUseCase;
use Modules\Automations\UseCases\AutomationsUpdateExpansionPointUseCase;

class AutomationsController extends Controller
{
    /**
    * Load a listing of automations.
    * @url /api/automation/list
    * @method GET
    * @routeName api.automation.list
    * @param AutomationsListUseCase $useCase
    */
    public function list(AutomationsListUseCase $useCase)
    {
        try {
            $useCaseResult = $useCase->execute();
            $result = (new AutomationsListTransformer($useCaseResult))->jsonResponse();

            return $this->successJsonResponse($result);
        } catch (\Throwable $exception) {
            $response = $this->failureJsonResponse($exception->getMessage());
        }

        return $response;
    }


    /**
    * Load a listing of addons.
    * @url /api/automation/addon-list
    * @method GET
    * @routeName api.automation.addon-list
    * @param AutomationsAddonListUseCase $useCase
    */
    public function addonList(AutomationsAddonListUseCase $useCase)
    {
        try {
            $useCaseResult = $useCase->execute();
            $result = (new AutomationsAddonListTransformer($useCaseResult))->jsonResponse();

            return $this->successJsonResponse($result);
        } catch (\Throwable $exception) {
            $response = $this->failureJsonResponse($exception->getMessage());
        }

        return $response;
    }


    /**
    * Load the automation.
    * @url /api/automation/load/{id}
    * @method GET
    * @routeName api.automation.load
    * @param AutomationsLoadUseCase $useCase
    * @param int $id
    */
    public function load(
        AutomationsLoadUseCase $useCase, 
        int $id
    )
    {
        try {
            $useCaseResult = $useCase->execute($id);

            //TODO:: add an error handler, for $useCaseResult == null; and redirect to 404
            $result = (new AutomationsLoadTransformer($useCaseResult))->jsonResponse();

            return $this->successJsonResponse($result);
        } catch (\Throwable $exception) {
            $response = $this->failureJsonResponse($exception->getMessage());
        }

        return $response;
    }


    /**
    * Create automation.
    * @url /api/automation/create
    * @method POST
    * @routeName api.automation.create
    * @param AutomationsCreateRequest $request
    * @param AutomationsCreateUseCase $useCase
    */
    public function create(
        AutomationsCreateRequest $request, 
        AutomationsCreateUseCase $useCase
    )
    {
        try {
            $automationsCreateDTO = (new AutomationsCreateDTOFactory())->create($request);

            $useCaseResult = $useCase->execute($automationsCreateDTO);
            $result = (new AutomationsCreateTransformer($useCaseResult))->jsonResponse();

            return $this->successJsonResponse($result);
        } catch (\Throwable $exception) {
            $response = $this->failureJsonResponse($exception->getMessage());
        }

        return $response;
    }

    /**
    * Update the automation.
    * @url /api/automation/update/{id}
    * @method PATCH
    * @routeName api.automation.settings.update
    * @param AutomationsUpdateRequest $request
    * @param AutomationsUpdateUseCase $useCase
    * @param int $id
    */
    public function update(
        AutomationsUpdateRequest $request, 
        AutomationsUpdateUseCase $useCase, 
        int $id
    )
    {
        try {
            $automationsUpdateDTO = (new AutomationsUpdateDTOFactory())->create($request);

            $useCase->execute($id, $automationsUpdateDTO);
            $result = (new DefaultUpdatedTransformer())->jsonResponse(); 

            return $this->successJsonResponse($result);
        } catch (\Throwable $exception) {
            $response = $this->failureJsonResponse($exception->getMessage());
        }

        return $response;
    }


    /**
    * Add the addon in automation.
    * @url /api/automation/add/{automationId}/addon
    * @method POST
    * @routeName api.automation.add.addon
    * @param AutomationsAddAddonRequest $request
    * @param AutomationsAddAddonUseCase $useCase
    * @param int $automationId
    */
    public function addAddon(
        AutomationsAddAddonRequest $request, 
        AutomationsAddAddonUseCase $useCase, 
        int $automationId)
    {
        try {
            $automationsAddAddonDTO = (new AutomationsAddAddonDTOFactory())->create($request);

            $useCaseResult = $useCase->execute($automationId, $automationsAddAddonDTO);
            $result = (new AutomationsAddAddonTransformer($useCaseResult))->jsonResponse();

            return $this->successJsonResponse($result);
        } catch (\Throwable $exception) {
            $response = $this->failureJsonResponse($exception->getMessage());
        }

        return $response;
    }

    
    /**
    * Change the position of an addon in automation.
    * @url /api/automation/change/{id}/addon-position
    * @method PATCH
    * @routeName api.automation.change.addon-position
    * @param AutomationsChangeAddonPositionRequest $request
    * @param AutomationsChangeAddonPositionUseCase $useCase
    * @param int $id
    */
    public function changeAddonPosition(
        AutomationsChangeAddonPositionRequest $request, 
        AutomationsChangeAddonPositionUseCase $useCase, 
        int $id
    )
    {
        try {
            $automationsChangeAddonPositionDTO = (new AutomationsChangeAddonPositionDTOFactory())->create($request);

            $useCase->execute($id, $automationsChangeAddonPositionDTO);
            $result = (new DefaultChangedTransformer())->jsonResponse();

            return $this->successJsonResponse($result);
        } catch (\Throwable $exception) {
            $response = $this->failureJsonResponse($exception->getMessage());
        }

        return $response;
    }


    /**
    * Change the position of expansion point in automation.
    * @url /api/automation/change/{id}/expansion-point-position
    * @method PATCH
    * @routeName api.automation.change.expansion-point-position
    * @param AutomationsChangeExpansionPointPositionRequest $request
    * @param AutomationsChangeExpansionPointPositionUseCase $useCase
    * @param int $id
    */
    public function changeExpansionPointPosition(
        AutomationsChangeExpansionPointPositionRequest $request, 
        AutomationsChangeExpansionPointPositionUseCase $useCase, 
        $id
    )
    {
        try {
            $automationsChangeExpansionPointPositionDTO = (new AutomationsChangeExpansionPointPositionDTOFactory())->create($request);

            $useCase->execute($id, $automationsChangeExpansionPointPositionDTO);
            $result = (new DefaultChangedTransformer())->jsonResponse();

            return $this->successJsonResponse($result);
        } catch (\Throwable $exception) {
            $response = $this->failureJsonResponse($exception->getMessage());
        }

        return $response;
    }

    
    /**
    * Change the addon data-field in automation.
    * @url /api/automation/change/{id}/addon/{addonId}/form-field
    * @method PATCH
    * @routeName api.automation.change.addon.form-field
    * @param AutomationsChangeAddonFormFieldRequest $request
    * @param AutomationsChangeAddonFormFieldUseCase $useCase
    * @param int $id
    * @param int $addonId
    */
    public function changeAddonFormField(
        AutomationsChangeAddonFormFieldRequest $request, 
        AutomationsChangeAddonFormFieldUseCase $useCase, 
        int $id, 
        int $addonId
    )
    {
        try {
            $automationsChangeAddonFormFieldDTO = (new AutomationsChangeAddonFormFieldDTOFactory())->create($request);

            $useCase->execute($id, $addonId, $automationsChangeAddonFormFieldDTO);
            $result = (new DefaultChangedTransformer())->jsonResponse();

            return $this->successJsonResponse($result);
        } catch (\Throwable $exception) {
            $response = $this->failureJsonResponse($exception->getMessage());
        }

        return $response;
    }

    /**
    * Delete the addon data-field in automation
    * @url /api/automation/delete/{id}/addon/{addonId}/form-field/{option}
    * @method DELETE
    * @routeName api.automation.delete.addon.form-field
    * @param AutomationsDeleteAddonFormFieldUseCase $useCase
    * @param int $id
    * @param int $addonId
    * @param string $option
    */
    public function deleteAddonFormField(
        AutomationsDeleteAddonFormFieldUseCase $useCase,
        int $id, 
        int $addonId, 
        string $option
    )
    {
        try {
            $useCase->execute($id, $addonId, $option);
            $result = (new DefaultDeletedTransformer())->jsonResponse();

            return $this->successJsonResponse($result);
        } catch (\Throwable $exception) {
            $response = $this->failureJsonResponse($exception->getMessage());
        }

        return $response;
    }


    /**
    * Delete the addon from automation.
    * @url /api/automation/delete/{id}/addon/{addonId}
    * @method DELETE
    * @routeName api.automation.delete.addon
    * @param AutomationsDeleteAddonUseCase $useCase
    * @param int $id
    * @param int $addonId
    */
    public function deleteAddon(
        AutomationsDeleteAddonUseCase $useCase, 
        int $id, 
        int $addonId
    )
    {
        try {
            $useCase->execute($id, $addonId);
            $result = (new DefaultDeletedTransformer())->jsonResponse();

            return $this->successJsonResponse($result);
        } catch (\Throwable $exception) {
            $response = $this->failureJsonResponse($exception->getMessage());
        }

        return $response;
    }

    /**
    * Create add-on node ExpansionPoint
    * @url api/automation/{automationId}/addon/{addonId}/create-expansion-point
    * @method POST
    * @routeName api.automation.create.expansion-point
    * @param AutomationsCreateExpansionPointRequest $request
    * @param AutomationsCreateExpansionPointUseCase $useCase
    * @param int $automationId
    * @param int $addonId
    */
    public function createExpansionPoint(
        AutomationsCreateExpansionPointRequest $request, 
        AutomationsCreateExpansionPointUseCase $useCase, 
        int $automationId, 
        int $addonId
    )
    {
        try {
            $automationsCreateExpansionPointDTO = (new AutomationsCreateExpansionPointDTOFactory())->create($request);

            $useCaseResult = $useCase->execute($automationId, $addonId, $automationsCreateExpansionPointDTO);
            $result = (new AutomationsCreateExpansionPointTransformer($useCaseResult))->jsonResponse();

            return $this->successJsonResponse($result);
        } catch (\Throwable $exception) {
            $response = $this->failureJsonResponse($exception->getMessage());
        }

        return $response;
    }


    /**
    * ExpansionPoint data change
    * @url /{automationId}/addon/{addonId}/update-expansion-point
    * @method PUT
    * @routeName api.automation.update.expansion-point
    * @param AutomationsUpdateExpansionPointRequest $request
    * @param AutomationsUpdateExpansionPointUseCase $useCase
    * @param int $automationId
    * @param int $addonId
    */
    public function updateExpansionPoint(
        AutomationsUpdateExpansionPointRequest $request, 
        AutomationsUpdateExpansionPointUseCase $useCase, 
        int $automationId, 
        int $addonId
    )
    {
        try {
            $automationsUpdateExpansionPointDTO = (new AutomationsUpdateExpansionPointDTOFactory())->create($request);

            $useCaseResult = $useCase->execute($automationId, $addonId, $automationsUpdateExpansionPointDTO);
            $result = (new DefaultUpdatedTransformer())->jsonResponse();

            return $this->successJsonResponse($result);
        } catch (\Throwable $exception) {
            $response = $this->failureJsonResponse($exception->getMessage());
        }

        return $response;
    }

    /**
    * Delete add-on node ExpansionPoint
    * @url api/automation/{automationId}/addon/{addonId}/delete-expansion-point
    * @method DELETE
    * @routeName api.automation.delete.expansion-point
    * @param AutomationsDeleteExpansionPointUseCase $useCase
    * @param int $automationId
    * @param int $addonId
    * @param string $key
    */
    public function deleteExpansionPoint(
        AutomationsDeleteExpansionPointUseCase $useCase, 
        int $automationId, 
        int $addonId,
        string $key,
    )
    {
        try {
            $useCaseResult = $useCase->execute($automationId, $addonId, $key);
            $result = (new DefaultDeletedTransformer())->jsonResponse();

            return $this->successJsonResponse($result);
        } catch (\Throwable $exception) {
            $response = $this->failureJsonResponse($exception->getMessage());
        }

        return $response;
    }




}
