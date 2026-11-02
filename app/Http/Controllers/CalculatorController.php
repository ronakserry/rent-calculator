<?php

namespace App\Http\Controllers;

use App\Core\Core;
use App\Http\Requests\CalculateRequest;
use Illuminate\Http\JsonResponse;

class CalculatorController extends Controller
{
    public function __invoke(CalculateRequest $request, Core $core): JsonResponse
    {
        $input = $request->validated();
        $amenities = $input['amenities'] ?? [];

        $payload = [
            'city' => $input['city'],
            'neighborhood' => $input['neighborhood'],
            'property_type' => $input['propertyType'],
            'area' => (int) $input['area'],
            'usage' => $input['usage'],
            'number_of_rooms' => (int) $input['rooms'],
            'floor' => (int) ($input['floor'] ?? 0),
            'construction_year' => (int) $input['year'],
            'amenities' => [
                'has_metro' => (bool) ($amenities['metro'] ?? false),
                'has_school' => (bool) ($amenities['school'] ?? false),
                'has_shopping_center' => (bool) ($amenities['malls'] ?? false),
                'has_parking' => (bool) ($amenities['parking'] ?? false),
                'has_storage' => (bool) ($amenities['storage'] ?? false),
                'has_elevator' => (bool) ($amenities['elevator'] ?? false),
                'has_hospital' => (bool) ($amenities['hospital'] ?? false),
            ],
        ];

        $result = $core->execute('calculator.calculate', $payload);

        return response()->json([
            'success' => true,
            'found' => $result['similar_properties_count'] > 0,
            'message' => $result['message'],
            'estimated_full_deposit' => $result['estimated_full_deposit'],
            'estimated_deposit' => $result['estimated_deposit'],
            'estimated_rent' => $result['estimated_rent'],
            'similar_properties' => $result['similar_properties'],
            'estimate_source' => $result['mode'],
            'similar_properties_source' => $result['similar_properties_count'] > 0 ? 'market' : null,
        ]);
    }
}
