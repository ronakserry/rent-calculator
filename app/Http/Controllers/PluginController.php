<?php

namespace App\Http\Controllers;

use App\Core\PluginManager;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PluginController
{
    public function toggle(Request $request, string $plugin, PluginManager $manager): JsonResponse
    {
        $validated = $request->validate([
            'enabled' => ['required', 'boolean'],
        ]);

        if (!$manager->setEnabled($plugin, (bool) $validated['enabled'])) {
            return response()->json(['message' => 'پلاگین موردنظر پیدا نشد.'], 404);
        }

        return response()->json([
            'message' => 'وضعیت پلاگین تغییر کرد.',
            'plugins' => $manager->all(),
        ]);
    }
}
