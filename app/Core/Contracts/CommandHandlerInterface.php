<?php

namespace App\Core\Contracts;

interface CommandHandlerInterface
{
    public function handle(array $payload): array;
}