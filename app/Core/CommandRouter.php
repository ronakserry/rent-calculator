<?php

namespace App\Core;

use App\Core\Exceptions\PluginNotFound;
use Illuminate\Contracts\Container\Container;

class CommandRouter
{
    public function __construct(
        private PluginRegistry $registry,
        private Container $container
    ) {
    }

    public function dispatch(
        string $command,
        array $payload = []
    ): array {
        $handlerClass = $this->registry->get($command);

        if (!$handlerClass) {
            throw new PluginNotFound(
                "Command not found: {$command}"
            );
        }

        $handler = $this->container->make($handlerClass);

        return $handler->handle($payload);
    }
}