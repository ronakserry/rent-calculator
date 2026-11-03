<?php

namespace App\Http\Controllers;

use App\Core\PluginManager;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PluginController extends Controller
{
    /**
     * نمایش فهرست پلاگین‌های آماده برنامه
     */
    public function index(PluginManager $manager): JsonResponse
    {
        return response()->json([
            'plugins' => $manager->all(),
        ]);
    }

    /**
     * فعال یا غیرفعال کردن یک پلاگین
     */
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
}
