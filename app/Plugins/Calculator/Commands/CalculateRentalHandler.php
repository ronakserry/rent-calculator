<?php

namespace App\Plugins\Calculator\Commands;

use App\Core\Contracts\CommandHandlerInterface;
use App\Plugins\Calculator\Services\RentalCalculatorService;

class CalculateRentalHandler implements CommandHandlerInterface
{
    public function __construct(
        private RentalCalculatorService $calculator
    ) {
    }

    public function handle(array $payload): array
    {
        return $this->calculator->calculate($payload);
    }
}