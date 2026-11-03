<?php

namespace App\Core;

use App\Core\Contracts\PluginInterface;
use App\Plugins\Calculator\RentalCalculatorPlugin;
use App\Plugins\Location\LocationPlugin;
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
            'description' => 'اعمال ضریب شهر و محله در محاسبه.',
            'class' => LocationPlugin::class,
            'default' => true,
        ],

        'similar-properties' => [
            'title' => 'مقایسه املاک مشابه',
            'description' => 'استفاده از دیتابیس فقط برای نمایش نمونه‌های مشابه.',
            'class' => null,
            'default' => true,
        ],
    ];

    public function __construct(
        private PluginRegistry $registry,
        private Container $container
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

            if ($plugin['class'] && class_exists($plugin['class'])) {
                $instance = $this->container->make($plugin['class']);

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
            ];
        }

        return $result;
    }

    public function isEnabled(string $plugin): bool
    {
        if (!isset(self::CATALOG[$plugin])) {
            return false;
        }

        $states = $this->states();

        return (bool) (
            $states[$plugin] ?? self::CATALOG[$plugin]['default']
        );
    }

    public function setEnabled(string $plugin, bool $enabled): bool
    {
        if (!isset(self::CATALOG[$plugin])) {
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
            if (!$this->isEnabled($id) || !$plugin['class']) {
                continue;
            }

            $instance = $this->container->make($plugin['class']);

            if (!$instance instanceof PluginInterface) {
                continue;
            }

            foreach ($instance->getCommands() as $command => $handler) {
                $this->registry->register($command, $handler);
            }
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