<?php

namespace App\Plugins;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PluginDefinitionRepository
{
    private const FILE = 'plugin-definitions.json';

    public function all(): array
    {
        $disk = Storage::disk('local');

        if (!$disk->exists(self::FILE)) {
            return [];
        }

        $definitions = json_decode($disk->get(self::FILE), true);

        return is_array($definitions) ? $definitions : [];
    }

    public function find(string $id): ?array
    {
        foreach ($this->all() as $plugin) {
            if (($plugin['id'] ?? null) === $id) {
                return $plugin;
            }
        }

        return null;
    }

    public function create(array $data): array
    {
        $plugins = $this->all();

        $plugin = [
            'id' => 'custom-' . Str::uuid()->toString(),
            'title' => $data['name'],
            'description' => $data['description'] ?? '',
            'category' => $data['category'],
            'icon' => $data['icon'] ?? 'puzzle',
            'kind' => $data['kind'],
            'fields' => $data['fields'] ?? [],
            'trigger' => $data['trigger'] ?? 'manual',
            'visibility' => $data['visibility'] ?? 'all',
            'created_at' => now()->toISOString(),
        ];

        $plugins[] = $plugin;

        $saved = Storage::disk('local')->put(
            self::FILE,
            json_encode(
                array_values($plugins),
                JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
            )
        );

        if (!$saved) {
            throw new \RuntimeException('ذخیره تعریف پلاگین انجام نشد.');
        }

        return $plugin;
    }
}
