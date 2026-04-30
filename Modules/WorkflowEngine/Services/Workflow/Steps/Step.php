<?php

namespace Modules\WorkflowEngine\Services\Workflow\Steps;

use App\Common\AddOns\Contracts\WorkflowEventBus;
use App\Common\AddOns\Contracts\HandlerInterface;
use Modules\WorkflowEngine\Data\Factories\StepProcessingContextFactory;
use Modules\WorkflowEngine\Domain\Entities\WorkflowAutomationAddOnEntity;

class Step
{
    private array $expansionPoints = [];

    function __construct(
        private WorkflowAutomationAddOnEntity $automationAddOn, 
        private int $addonIdentifier
    )
    {}

    public function getStepKey($addonIdentifier = null) :string
    {
        return 'step-'.(is_null($addonIdentifier) ? $this->addonIdentifier : $addonIdentifier );
    }

    public function addExpansionPoint(
        int|null $nextAddonIdentifier, 
        string|null $key = 'default'
    )
    {
        $key = $key?: 'default';
        $this->expansionPoints[$key] = is_null($nextAddonIdentifier) 
                ? null 
                : $this->getStepKey($nextAddonIdentifier);
    }

    public function execute(WorkflowEventBus $bus, $data)
    {
        $serviceProvider = collect(app()->tagged('AddonsServiceProviders'))
            ->first(
                fn ($service) => $service->getAlias() == $this->automationAddOn->getAlias()
            );        

        if (!$serviceProvider) {
            // TODO:: make a separate error handler
            throw new \Error('serviceProvider error!'); 
        }

        $handlerClass = $serviceProvider->getHandler();
        $this->executeAddonHandler( app($handlerClass), $bus, $data );
    }    

    private function executeAddonHandler(HandlerInterface $handler, WorkflowEventBus $bus,  $data)
    {
        $stepProcessingContext = (new StepProcessingContextFactory())
                ->create(
                    $bus,
                    $this->automationAddOn,
                    $this->expansionPoints, 
                    $data
                );
        $handler->execute($stepProcessingContext);
    }

    public function getAutomationAddOn()
    {
        return $this->automationAddOn;
    }

}