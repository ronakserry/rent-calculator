<?php

namespace App\Http\Controllers;

use App\Plugins\Calculator\Services\RentalCalculatorService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class PropertyController extends Controller
{
    public function estimate(
        Request $request,
        RentalCalculatorService $calculator
    ) {
        $validated = $request->validate([
            'city' => ['required', 'string', 'max:100'],
            'neighborhood' => ['required', 'string', 'max:100'],

            'propertyType' => [
                'required',
                'string',
                'max:100',
            ],

            'area' => [
                'required',
                'integer',
                'min:1',
                'max:10000',
            ],

            'usage' => [
                'required',
                'string',
                'max:100',
            ],

            'rooms' => [
                'required',
                'integer',
                'min:0',
                'max:30',
            ],

            'floor' => [
                'nullable',
                'integer',
                'min:0',
            ],

            'year' => [
                'required',
                'integer',
                'min:1300',
                'max:1500',
            ],

            'amenities' => ['nullable', 'array'],
            'amenities.metro' => ['nullable', 'boolean'],
            'amenities.school' => ['nullable', 'boolean'],
            'amenities.malls' => ['nullable', 'boolean'],
            'amenities.parking' => ['nullable', 'boolean'],
            'amenities.storage' => ['nullable', 'boolean'],
            'amenities.elevator' => ['nullable', 'boolean'],
            'amenities.hospital' => ['nullable', 'boolean'],
        ]);

        $data = [
            'city' => $validated['city'],
            'neighborhood' => $validated['neighborhood'],
            'property_type' => $validated['propertyType'],
            'area' => (int) $validated['area'],
            'usage' => $validated['usage'],
            'number_of_rooms' => (int) $validated['rooms'],
            'floor' => (string) ($validated['floor'] ?? ''),
            'construction_year' => (int) $validated['year'],

            'has_metro' => (bool) data_get(
                $validated,
                'amenities.metro',
                false
            ),

            'has_school' => (bool) data_get(
                $validated,
                'amenities.school',
                false
            ),

            'has_shopping_center' => (bool) data_get(
                $validated,
                'amenities.malls',
                false
            ),

            'has_parking' => (bool) data_get(
                $validated,
                'amenities.parking',
                false
            ),

            'has_storage' => (bool) data_get(
                $validated,
                'amenities.storage',
                false
            ),

            'has_elevator' => (bool) data_get(
                $validated,
                'amenities.elevator',
                false
            ),

            'has_hospital' => (bool) data_get(
                $validated,
                'amenities.hospital',
                false
            ),
        ];

        try {
            $result = $calculator->calculate($data);

            return response()->json([
                'success' => true,

                'message' => $result['message'],

                'estimated_full_deposit' =>
                    $result['estimated_full_deposit'],

                'estimated_deposit' =>
                    $result['estimated_deposit'],

                'estimated_rent' =>
                    $result['estimated_rent'],

                'base_full_deposit' =>
                    $result['base_full_deposit'],

                'factor' => $result['factor'],

                'sample_count' =>
                    $result['similar_properties_count'],

                'similar_properties' =>
                    $result['similar_properties'],
            ]);
        } catch (ValidationException $exception) {
            throw $exception;
        }
    }
}