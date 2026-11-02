<?php

namespace App\Core;

use App\Core\Contracts\CommandHandlerInterface;
use App\Core\Exceptions\PluginRegisterException;

class PluginRegistry
{
    /** @var array<string, class-string<CommandHandlerInterface>> */
    private array $handlers = [];

    public function __construct(private CommandParser $parser)
    {
    }

    public function registerMany(array $commands): void
    {
        $normalized = [];

        foreach ($commands as $command => $handlerClass) {
            $command = $this->parser->parse((string) $command);

            if (! is_string($handlerClass) || ! class_exists($handlerClass)) {
                throw new PluginRegisterException("Handler class not found for command: {$command}");
            }

            if (! is_subclass_of($handlerClass, CommandHandlerInterface::class)) {
                throw new PluginRegisterException("Invalid handler for command {$command}: {$handlerClass}");
            }

            if (isset($this->handlers[$command]) || isset($normalized[$command])) {
                throw new PluginRegisterException("Command already registered: {$command}");
            }

            $normalized[$command] = $handlerClass;
        }

        // Validate the whole plugin before mutating the registry.
        $this->handlers = array_merge($this->handlers, $normalized);
    }

    public function register(string $command, string $handlerClass): void
    {
        $this->registerMany([$command => $handlerClass]);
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
