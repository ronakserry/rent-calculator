<?php

namespace App\Core;

use App\Core\Contracts\PluginInterface;
use App\Plugins\Calculator\RentalCalculatorPlugin;
use App\Plugins\Location\LocationPlugin;
use App\Plugins\PluginDefinitionRepository;
use Illuminate\Contracts\Container\Container;
use Illuminate\Support\Facades\Storage;

class PluginManager
{
    private const CATALOG = [
        'calculator' => [
            'title' => 'محاسبه‌گر رهن و اجاره',
            'description' => 'محاسبه مبلغ رهن و اجاره با اطلاعات واردشده در فرم.',
            'class' => RentalCalculatorPlugin::class,
            'default' => true,
        ],

        'location' => [
            'title' => 'ضرایب مکانی',
            'description' => 'اعمال ضریب هر محله',
            'class' => LocationPlugin::class,
            'default' => true,
        ],

        'similar-properties' => [
            'title' => 'مقایسه املاک مشابه',
            'description' => 'مقایسه املاک با املاک مشابه ثبت شده',
            'class' => null,
            'default' => true,
        ],
    ];

    public function __construct(
        private PluginRegistry $registry,
        private Container $container,
        private PluginDefinitionRepository $definitions
    ) {
    }

    public function all(): array
    {
        $states = $this->states();
        $result = [];

        foreach (self::CATALOG as $id => $plugin) {
            $enabled = (bool) (
                $states[$id] ?? $plugin['default']
            );

            $commands = [];

            if (
                $plugin['class'] &&
                class_exists($plugin['class'])
            ) {
                $instance = $this->container->make(
                    $plugin['class']
                );

                if ($instance instanceof PluginInterface) {
                    $commands = array_keys(
                        $instance->getCommands()
                    );
                }
            }

            $result[] = [
                'id' => $id,
                'name' => $id,
                'title' => $plugin['title'],
                'description' => $plugin['description'],
                'commands' => $commands,
                'enabled' => $enabled,
                'custom' => false,
            ];
        }

        foreach ($this->definitions->all() as $plugin) {
            $id = $plugin['id'] ?? null;

            if (!$id) {
                continue;
            }

            $result[] = [
                'id' => $id,
                'name' => $id,
                'title' => $plugin['title'] ?? 'پلاگین سفارشی',
                'description' => $plugin['description'] ?? '',
                'commands' => [],
                'enabled' => (bool) ($states[$id] ?? true),
                'custom' => true,
                'category' => $plugin['category'] ?? 'other',
                'kind' => $plugin['kind'] ?? 'tool',
                'fields' => $plugin['fields'] ?? [],
            ];
        }

        return $result;
    }

    public function isEnabled(string $plugin): bool
    {
        $states = $this->states();

        if (isset(self::CATALOG[$plugin])) {
            return (bool) (
                $states[$plugin] ??
                self::CATALOG[$plugin]['default']
            );
        }

        if ($this->definitions->find($plugin) === null) {
            return false;
        }

        return (bool) ($states[$plugin] ?? true);
    }


    public function setEnabled(
        string $plugin,
        bool $enabled
    ): bool {
        $isBuiltIn = isset(self::CATALOG[$plugin]);

        $isCustom = $this->definitions->find($plugin) !== null;

        if (!$isBuiltIn && !$isCustom) {
            return false;
        }

        $states = $this->states();

        $states[$plugin] = $enabled;

        $saved = Storage::disk('local')->put(
            'plugins.json',
            json_encode(
                $states,
                JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
            )
        );

        if ($saved) {
            $this->syncRegistry();
        }

        return $saved;
    }

    
public function syncRegistry(): void
{
    $this->registry->unregisterAll();
    foreach (self::CATALOG as $id => $plugin) {
        if (
            !$this->isEnabled($id) ||
            !$plugin['class']
        ) {
            continue;
        }

        $instance = $this->container->make(
            $plugin['class']
        );

        if (!$instance instanceof PluginInterface) {
            continue;
        }

        foreach ($instance->getCommands() as $command => $handler) {
            $this->registry->register(
                $command,
                $handler
            );
        }
    }

    $customHandler = \App\Plugins\Custom\CustomPluginHandler::class;

    foreach ($this->definitions->all() as $plugin) {
        $id = $plugin['id'] ?? null;

        if (!$id || !$this->isEnabled($id)) {
            continue;
        }

        $command = 'custom.' . $id;

        $this->registry->register(
            $command,
            $customHandler
        );
    }
}


    private function states(): array
    {
        $disk = Storage::disk('local');

        if (!$disk->exists('plugins.json')) {
            return [];
        }

        $states = json_decode(
            $disk->get('plugins.json'),
            true
        );

        return is_array($states) ? $states : [];
    }
}