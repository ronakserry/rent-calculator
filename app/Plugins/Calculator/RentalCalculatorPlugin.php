<?php

namespace App\Plugins\Calculator;

use App\Core\Contracts\PluginInterface;
use App\Plugins\Calculator\Commands\CalculateRentalHandler;

class RentalCalculatorPlugin implements PluginInterface
{
    public function getName(): string
    {
        return 'rental-calculator';
    }

    public function getCommands(): array
    {
        return [
            'calculator.calculate' => CalculateRentalHandler::class,
        ];
    }
}