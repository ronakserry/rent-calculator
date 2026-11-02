<?php

namespace App\Http\Controllers;

use App\Plugins\Location\Services\LocationFactorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LocationController
{
    public function show(LocationFactorService $service): JsonResponse
    {
        return response()->json($service->all());
    }

    public function update(Request $request, LocationFactorService $service): JsonResponse
    {
        $validated = $request->validate([
            'default_factor' => ['required', 'numeric', 'between:0.1,5'],
            'locations' => ['present', 'array'],
            'locations.*.city' => ['required', 'string', 'max:100'],
            'locations.*.neighborhood' => ['required', 'string', 'max:100'],
            'locations.*.factor' => ['required', 'numeric', 'between:0.1,5'],
        ]);

        return response()->json([
            'message' => 'ضرایب مکانی ذخیره شد.',
            'settings' => $service->save($validated),
        ]);
    }
}
