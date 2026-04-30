<?php

namespace Modules\WorkflowEngine\Services\Workflow\EventBus;
use App\Common\AddOns\Contracts\WorkflowEventBus;

class SyncEventBus implements WorkflowEventBus {
    private array $handlers = [];

    public function subscribe(string $event, callable $handler): void {
        $this->handlers[$event][] = $handler;
    }

    public function publish(string $event, array $payload): void {
        foreach ($this->handlers[$event] ?? [] as $handler) {
            $handler($payload);
        }
    }
}