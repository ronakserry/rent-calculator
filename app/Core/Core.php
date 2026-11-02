<?php

namespace App\Core;

class Core
{
    public function __construct(
        private CommandParser $parser,
        private CommandRouter $router
    ) {
    }

    public function execute(
        string $command,
        array $payload = []
    ): array {
        $parsedCommand = $this->parser->parse($command);

        return $this->router->dispatch(
            $parsedCommand,
            $payload
        );
    }
}