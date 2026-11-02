<?php

namespace App\Plugins\Location\Commands;

use App\Core\Contracts\CommandHandlerInterface;
use App\Plugins\Location\Services\LocationFactorService;

class ResolveLocationFactorHandler implements CommandHandlerInterface
{
    public function __construct(private LocationFactorService $factors)
    {
    }

    public function handle(array $payload): array
    {
        $factor = $this->factors->factorFor(
            (string) ($payload['city'] ?? ''),
            (string) ($payload['neighborhood'] ?? '')
        );

        return ['factor' => $factor];
    }
}
