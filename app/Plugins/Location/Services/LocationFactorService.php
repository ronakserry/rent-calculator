<?php

namespace App\Plugins\Location\Services;

class LocationFactorService
{
    private const FILE = 'app/location-factors.json';

    public function all(): array
    {
        $path = storage_path(self::FILE);
        if (!is_file($path)) {
            $legacyPath = storage_path('app/shiraz-location-factors.json');
            if (is_file($legacyPath)) {
                $path = $legacyPath;
            } else {
                return ['default_factor' => 1.0, 'locations' => []];
            }
        }

        $data = json_decode((string) file_get_contents($path), true);
        if (!is_array($data)) {
            return ['default_factor' => 1.0, 'locations' => []];
        }

        return [
            'default_factor' => (float) ($data['default_factor'] ?? 1.0),
            'locations' => is_array($data['locations'] ?? null) ? $data['locations'] : [],
        ];
    }

    public function factorFor(string $city, string $neighborhood): float
    {
        $data = $this->all();
        $key = $this->key($city, $neighborhood);
        return (float) ($data['locations'][$key]['factor'] ?? $data['default_factor'] ?? 1.0);
    }

    public function save(array $input): array
    {
        $default = (float) ($input['default_factor'] ?? 1.0);
        $locations = [];
        foreach (($input['locations'] ?? []) as $row) {
            $city = trim((string) ($row['city'] ?? ''));
            $neighborhood = trim((string) ($row['neighborhood'] ?? ''));
            if ($city === '' || $neighborhood === '') {
                continue;
            }
            $locations[$this->key($city, $neighborhood)] = [
                'city' => $city,
                'neighborhood' => $neighborhood,
                'factor' => (float) $row['factor'],
            ];
        }

        $data = ['default_factor' => $default, 'locations' => $locations];
        $path = storage_path(self::FILE);
        if (!is_dir(dirname($path))) {
            mkdir(dirname($path), 0755, true);
        }
        file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
        return $data;
    }

    private function key(string $city, string $neighborhood): string
    {
        $value = trim($city) . '|' . trim($neighborhood);
    
        return function_exists('mb_strtolower')
            ? mb_strtolower($value, 'UTF-8')
            : strtolower($value);
    }
}
