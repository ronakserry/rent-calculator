<?php

namespace App\Plugins\Location;

use App\Core\Contracts\PluginInterface;
use App\Plugins\Location\Commands\ResolveLocationFactorHandler;

class LocationPlugin implements PluginInterface
{
    public function getName(): string
    {
        return 'location';
    }

    public function getCommands(): array
    {
        return [
            'location.factor' => ResolveLocationFactorHandler::class,
        ];
    }
}
