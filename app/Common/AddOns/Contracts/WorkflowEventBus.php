<?php
namespace App\Common\AddOns\Contracts;

interface WorkflowEventBus {
    public function publish(string $event, array $payload): void;
}
