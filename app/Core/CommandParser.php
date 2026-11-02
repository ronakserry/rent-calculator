<?php

namespace App\Core;

use InvalidArgumentException;

class CommandParser
{
    public function parse(string $command): string
    {
        $command = trim($command);

        if ($command === '') {
            throw new InvalidArgumentException('Command cannot be empty.');
        }

        if (!preg_match('/^[a-zA-Z0-9_.-]+$/', $command)) {
            throw new InvalidArgumentException('Invalid command format.');
        }

        return strtolower($command);
    }
}