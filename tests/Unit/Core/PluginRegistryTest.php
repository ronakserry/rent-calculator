<?php

namespace Tests\Unit\Core;

use App\Core\CommandParser;
use App\Core\Contracts\CommandHandlerInterface;
use App\Core\Exceptions\PluginRegisterException;
use App\Core\PluginRegistry;
use PHPUnit\Framework\TestCase;

class PluginRegistryTest extends TestCase
{
    public function test_it_normalizes_commands_and_registers_valid_handlers(): void
    {
        $registry = new PluginRegistry(new CommandParser());
        $registry->register(' Calculator.Calculate ', TestCommandHandler::class);

        $this->assertSame(TestCommandHandler::class, $registry->get('calculator.calculate'));
    }

    public function test_it_rejects_invalid_handlers_without_partial_registration(): void
    {
        $registry = new PluginRegistry(new CommandParser());

        try {
            $registry->registerMany([
                'valid.command' => TestCommandHandler::class,
                'invalid.command' => \stdClass::class,
            ]);
            $this->fail('Expected plugin registration to fail.');
        } catch (PluginRegisterException) {
            $this->assertSame([], $registry->all());
        }
    }
}

class TestCommandHandler implements CommandHandlerInterface
{
    public function handle(array $payload): array
    {
        return $payload;
    }
}
