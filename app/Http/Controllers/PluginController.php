<?php

namespace App\Http\Controllers;

use App\Core\CommandRouter;
use App\Core\PluginManager;
use App\Plugins\PluginDefinitionRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class PluginController extends Controller
{
    public function index(PluginManager $manager): JsonResponse
    {
        return response()->json([
            'plugins' => $manager->all(),
        ]);
    }

    public function toggle(
        Request $request,
        string $plugin,
        PluginManager $manager
    ): JsonResponse {
        $validated = $request->validate([
            'enabled' => ['required', 'boolean'],
        ]);

        $updated = $manager->setEnabled(
            $plugin,
            (bool) $validated['enabled']
        );

        if (!$updated) {
            return response()->json([
                'success' => false,
                'message' => 'پلاگین موردنظر پیدا نشد.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'وضعیت پلاگین تغییر کرد.',
            'plugins' => $manager->all(),
        ]);
    }

    public function execute(
        Request $request,
        string $plugin,
        PluginManager $manager,
        PluginDefinitionRepository $definitions,
        CommandRouter $router
    ): JsonResponse {
        $definition = $definitions->find($plugin);

        if (!$definition) {
            return response()->json([
                'success' => false,
                'message' => 'پلاگین موردنظر پیدا نشد.',
            ], 404);
        }

        if (!$manager->isEnabled($plugin)) {
            return response()->json([
                'success' => false,
                'message' => 'این پلاگین غیرفعال است.',
            ], 403);
        }

        $validated = $request->validate([
            'values' => ['required', 'array'],
        ]);

        $result = $router->dispatch(
            'custom.' . $plugin,
            [
                'plugin_id' => $plugin,
                'values' => $validated['values'],
            ]
        );

        return response()->json([
            'success' => true,
            'result' => $result,
        ]);
    }
}
