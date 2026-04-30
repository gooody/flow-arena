<?php

namespace Modules\WorkflowEngine\Services\Workflow;

use Modules\WorkflowEngine\Services\Workflow\Steps\Step;
use App\Infrastructure\Automation\Contracts\AutomationInterface;	 
use Modules\WorkflowEngine\Domain\Factories\WorkflowAutomationEntityFactory;
use Modules\WorkflowEngine\Exceptions\WorkflowStepException;
use Modules\WorkflowEngine\Domain\Entities\WorkflowRunnerAddLogEntity;
use Modules\WorkflowEngine\Domain\Entities\WorkflowRunnerAddStepLogEntity;
use App\Infrastructure\Log\Contracts\LogInterface;	 

class WorkflowRunner 
{
    private $automation;
    private $automationAddOns = [];
    private Step|null $initialAutomationStep = null;

    function __construct( 
        private WorkflowManager $workflowManager,
        private AutomationInterface $automationRepository,
        private LogInterface $logRepository
    )
    { }

    function executeAutomation( int $automationId )
    {
        $this->automation = $this->automationRepository->load($automationId, WorkflowAutomationEntityFactory::class);
        foreach($this->automation->getAutomationAddOn() AS $automationAddOn) {
            $this->automationAddOns[$automationAddOn->getId()] = $automationAddOn;
        }

        $this->initSteps();

        if ($this->initialAutomationStep) {
            try {
                $this->workflowManager->execute($this->initialAutomationStep->getStepKey());
                
            } catch (WorkflowStepException $e) {
                $entity = new WorkflowRunnerAddStepLogEntity(
                    $this->automation->getId(),
                    $this->automation->getTitle(),
                    $e->getStep()->getAutomationAddOn()->getId(),
                    $e->getStepData(),
                    $e->getMessage()
                );
                $this->logRepository->addStepError($entity);
                return;

            } catch (\Exception $e) {
                $entity = new WorkflowRunnerAddLogEntity(
                    $this->automation->getId(),
                    $this->automation->getTitle(),
                    $e->getMessage()
                );

                $this->logRepository->addError($entity);
                return;
            }
        }

        $this->logRepository->addSussess(new WorkflowRunnerAddLogEntity(
            $this->automation->getId(),
            $this->automation->getTitle(),
            ''
        ));

    }

    private function initSteps()
    {
        $expansionPoints = [];

        foreach($this->automation->getAutomationExpansionPoint() AS $expansionPoint) {
            $fromId = $expansionPoint->getFromAutomationAddOnId();
            
            if (!isset($expansionPoints[ $fromId ])) {
                $expansionPoints[ $fromId ] =  new Step(
                    $this->automationAddOns[ $fromId ],
                    $fromId
                );
            }

            $expansionPoints[ $fromId ]->addExpansionPoint(
                $expansionPoint->getToAutomationAddOnId(),
                $expansionPoint->getKey()
            );
        }
        $this->initialAutomationStep = $expansionPoints[ $this->automation->getInitialAutomationAddOnId() ] ?? null;

        foreach($expansionPoints AS $step) {
            $this->workflowManager->addStep($step->getStepKey(), $step);
        }   
    }
}