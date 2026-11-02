<?php

namespace App\Http\Controllers;

use App\Core\Core;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    public function estimate(Request $request, Core $core)
    {
        $validated = $request->validate([
            'city' => ['required', 'string', 'max:100'],
            'neighborhood' => ['required', 'string', 'max:100'],
            'propertyType' => ['required', 'string', 'max:100'],
            'area' => ['required', 'integer', 'min:1', 'max:10000'],
            'usage' => ['required', 'string', 'max:100'],
            'rooms' => ['required', 'integer', 'min:0', 'max:30'],
            'floor' => ['nullable', 'integer', 'min:0', 'max:200'],
            'year' => ['required', 'integer', 'min:1300', 'max:1405'],
            'amenities' => ['nullable', 'array'],
            'amenities.metro' => ['nullable', 'boolean'],
            'amenities.school' => ['nullable', 'boolean'],
            'amenities.malls' => ['nullable', 'boolean'],
            'amenities.parking' => ['nullable', 'boolean'],
            'amenities.storage' => ['nullable', 'boolean'],
            'amenities.elevator' => ['nullable', 'boolean'],
            'amenities.hospital' => ['nullable', 'boolean'],
        ]);

        $amenities = $validated['amenities'] ?? [];
        $result = $core->execute('calculator.calculate', [
            'city' => $validated['city'],
            'neighborhood' => $validated['neighborhood'],
            'property_type' => $validated['propertyType'],
            'area' => (int) $validated['area'],
            'usage' => $validated['usage'],
            'number_of_rooms' => (int) $validated['rooms'],
            'floor' => (int) ($validated['floor'] ?? 0),
            'construction_year' => (int) $validated['year'],
            'amenities' => [
                'has_metro' => (bool) ($amenities['metro'] ?? false),
                'has_school' => (bool) ($amenities['school'] ?? false),
                'has_shopping_center' => (bool) ($amenities['malls'] ?? false),
                'has_parking' => (bool) ($amenities['parking'] ?? false),
                'has_storage' => (bool) ($amenities['storage'] ?? false),
                'has_elevator' => (bool) ($amenities['elevator'] ?? false),
                'has_hospital' => (bool) ($amenities['hospital'] ?? false),
            ],
        ]);

        return response()->json([
            'success' => true,
            'message' => $result['message'],
            'estimated_full_deposit' => $result['estimated_full_deposit'],
            'estimated_deposit' => $result['estimated_deposit'],
            'estimated_rent' => $result['estimated_rent'],
            'similar_properties' => $result['similar_properties'],
        ]);
    }
}
