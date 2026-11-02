<?php

namespace App\Http\Controllers;

use App\Core\Core;
use App\Http\Requests\CalculateRequest;
use App\Models\Property;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class CalculatorController extends Controller
{
    public function __invoke(
        CalculateRequest $request,
        Core $core
    ): JsonResponse {

        $input = $request->validated();

        $amenities = $input['amenities'] ?? [];

        // اطلاعات فرم فعلی کاربر
        $payload = [
            'city' => $input['city'],
            'neighborhood' => $input['neighborhood'],

            'price' => (int) round((float) $input['price']),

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

        $result = $core->execute(
            'calculator.calculate',
            $payload
        );
        $user = null;

        if ($token = $request->cookie('login_token')) {

            $user = User::query()
                ->where('login_token', hash('sha256', $token))
                ->first();
        }
        Property::query()->create([

            'user_id' => $user?->id,

            'is_seeded' => false,

            'city' => $payload['city'],

            'neighborhood' => $payload['neighborhood'],

            'property_type' => $payload['property_type'],

            'input_price' => $payload['price'],

            'area' => $payload['area'],

            'usage' => $payload['usage'],

            'number_of_rooms' => $payload['number_of_rooms'],

            'floor' => (string) $payload['floor'],

            'construction_year' => $payload['construction_year'],

            ...$payload['amenities'],

            'total_deposit' => $result['estimated_full_deposit'],

            'deposit_amount' => $result['estimated_deposit'],

            'rent_amount' => $result['estimated_rent'],
        ]);

        return response()->json([

            'success' => true,

            'found' => false,

            'message' => $result['message'],

            'estimated_full_deposit' => $result['estimated_full_deposit'],

            'estimated_deposit' => $result['estimated_deposit'],

            'estimated_rent' => $result['estimated_rent'],

            'similar_properties' => [],

            'estimate_source' => 'form_input',

            'similar_properties_source' => null,
        ]);
    }
}
