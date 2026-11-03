<?php

namespace App\Core;

use App\Core\Contracts\CommandHandlerInterface;
use App\Core\Exceptions\PluginRegisterException;

class PluginRegistry
{
    private array $handlers = [];

    public function register(string $command, string $handlerClass): void
    {
        if (!class_exists($handlerClass)) {
            throw new PluginRegisterException(
                "Handler class not found: {$handlerClass}"
            );
        }

        if (!is_subclass_of($handlerClass, CommandHandlerInterface::class)) {
            throw new PluginRegisterException(
                "Invalid handler: {$handlerClass}"
            );
        }

        if (isset($this->handlers[$command])) {
            throw new PluginRegisterException(
                "Command already registered: {$command}"
            );
        }

        $this->handlers[$command] = $handlerClass;
    }

    public function unregister(string $command): void
    {
        unset($this->handlers[$command]);
    }

    public function unregisterAll(): void
    {
        $this->handlers = [];
    }

    public function get(string $command): ?string
    {
        return $this->handlers[$command] ?? null;
    }

    public function all(): array
    {
        return $this->handlers;
    }
}