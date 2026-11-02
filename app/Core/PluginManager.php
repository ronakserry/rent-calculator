<?php

namespace App\Core;

use App\Core\Contracts\PluginInterface;

class PluginManager
{
    /** @var array<string, PluginInterface> */
    private array $plugins = [];

    /** @var array<string, bool> */
    private array $enabled = [];

    public function __construct(private PluginRegistry $registry)
    {
    }

    public function register(PluginInterface $plugin): void
    {
        $name = $plugin->getName();
        if (isset($this->plugins[$name])) {
            return;
        }

        $this->plugins[$name] = $plugin;
        $states = $this->readStates();
        $this->enabled[$name] = (bool) ($states[$name] ?? true);

        if ($this->enabled[$name]) {
            $this->registerCommands($plugin);
        }
    }

    public function setEnabled(string $name, bool $enabled): bool
    {
        $plugin = $this->plugins[$name] ?? null;
        if (!$plugin) {
            return false;
        }

        if ($enabled) {
            $this->registerCommands($plugin);
        } else {
            foreach (array_keys($plugin->getCommands()) as $command) {
                $this->registry->unregister($command);
            }
        }

        $this->enabled[$name] = $enabled;
        $states = $this->readStates();
        $states[$name] = $enabled;
        $this->writeStates($states);

        return true;
    }

    private function registerCommands(PluginInterface $plugin): void
    {
        foreach ($plugin->getCommands() as $command => $handler) {
            if ($this->registry->get($command) === null) {
                $this->registry->register($command, $handler);
            }
        }
    }


    private function readStates(): array
    {
        $path = storage_path('app/plugin-manager.json');
        if (!is_file($path)) {
            return [];
        }

        $decoded = json_decode((string) file_get_contents($path), true);
        return is_array($decoded) ? $decoded : [];
    }

    private function writeStates(array $states): void
    {
        $path = storage_path('app/plugin-manager.json');
        $directory = dirname($path);
        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        file_put_contents(
            $path,
            json_encode($states, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
            LOCK_EX
        );
    }

    public function all(): array
    {
        $items = [];
        foreach ($this->plugins as $plugin) {
            $name = $plugin->getName();
            $items[] = [
                'name' => $name,
                'commands' => array_keys($plugin->getCommands()),
                'enabled' => $this->enabled[$name] ?? false,
            ];
        }
        return $items;
    }
}
