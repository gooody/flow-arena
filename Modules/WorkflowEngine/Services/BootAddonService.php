<?php

namespace Modules\WorkflowEngine\Services;
use App\Infrastructure\Automation\Contracts\AutomationInterface;	 
use Modules\WorkflowEngine\Domain\Factories\BootAddonsCollectionFactory;

class BootAddonService
{
    private AutomationInterface $automationRepository;

    public function __construct(
        private string $alias
    )
    {
        $this->automationRepository = app(AutomationInterface::class);
    }

    public function getAddonAutomations()
    {
        if (!$this->automationRepository->isTableExists()) {
            return [];
        }

        return $this->automationRepository->findByAlias( 
            $this->alias,
            BootAddonsCollectionFactory::class
        );
    }

}