<?php

namespace App\Core\Contracts;

interface PluginInterface
{
    public function getName(): string;
    public function getCommands(): array;
}