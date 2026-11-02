<?php

namespace App\Core;

use App\Core\Contracts\PluginInterface;
use App\Core\Exceptions\PluginRegisterException;

class PluginManager
{
    /** @var array<string, PluginInterface> */
    private array $plugins = [];

    public function __construct(private PluginRegistry $registry)
    {
    }

    public function register(PluginInterface $plugin): void
    {
        $name = trim($plugin->getName());

        if ($name === '') {
            throw new PluginRegisterException('Plugin name cannot be empty.');
        }

        if (isset($this->plugins[$name])) {
            throw new PluginRegisterException("Plugin already registered: {$name}");
        }

        $commands = $plugin->getCommands();
        if ($commands === []) {
            throw new PluginRegisterException("Plugin {$name} does not expose any commands.");
        }

        $this->registry->registerMany($commands);
        $this->plugins[$name] = $plugin;
    }

    public function all(): array
    {
        return $this->plugins;
    }
}
