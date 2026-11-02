<?php

namespace App\Http\Controllers;

use App\Http\Requests\CalculateRequest;
use App\Models\Property;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Collection;

class CalculatorController extends Controller
{
    public function __invoke(CalculateRequest $request): JsonResponse
    {
        $data = $request->validated();

        $estimate = $this->calculateEstimate($data);
        $similarResult = $this->findSimilarProperties($data);

        return response()->json([
            'success' => true,
            'found' => $similarResult['properties']->isNotEmpty(),

            'message' => $similarResult['properties']->isNotEmpty()
                ? 'تخمین انجام شد و املاک مشابه نیز پیدا شدند.'
                : 'تخمین بر اساس اطلاعات فرم انجام شد؛ ملک مشابهی در دیتابیس پیدا نشد.',

            'estimated_full_deposit' => $estimate['full_deposit'],
            'estimated_deposit' => $estimate['deposit'],
            'estimated_rent' => $estimate['rent'],

            'similar_properties' => $this->formatSimilarProperties(
                $similarResult['properties']
            ),

            'estimate_source' => 'formula',
            'similar_properties_source' => $similarResult['source'],
        ]);
    }


    private function calculateEstimate(array $data): array
    {
        $basePricePerMeter = 20_000_000;
        $depositPercentage = 0.70;
        $conversionRate = 30_000;

        $area = (float) ($data['area'] ?? 0);
        $rooms = (int) ($data['rooms'] ?? 0);
        $floor = (int) ($data['floor'] ?? 0);
        $year = (int) ($data['year'] ?? 1405);

        if ($area <= 0) {
            throw new \InvalidArgumentException(
                'متراژ واردشده معتبر نیست.'
            );
        }


        $propertyTypeFactors = [
            'apartment' => 1.00,
            'villa' => 1.15,
            'house' => 1.05,
        ];

        $propertyType = $data['propertyType'] ?? 'apartment';

        $propertyTypeFactor = $propertyTypeFactors[$propertyType] ?? 1.00;


        $roomFactors = [
            0 => 0.95,
            1 => 0.97,
            2 => 1.00,
            3 => 1.04,
            4 => 1.08,
        ];

        $roomFactor = $roomFactors[$rooms] ?? 1.00;

        $currentYear = 1405;

        $buildingAge = max(0, $currentYear - $year);

        $ageReduction = min(
            $buildingAge * 0.005,
            0.20
        );

        $ageFactor = 1 - $ageReduction;


        $floorAdjustment = min(
            abs($floor) * 0.005,
            0.03
        );

        $floorFactor = $floor >= 0
            ? 1 + $floorAdjustment
            : 1 - $floorAdjustment;


        $amenityFactors = [
            'parking' => 0.02,
            'storage' => 0.01,
            'elevator' => 0.02,
            'metro' => 0.01,
            'school' => 0.005,
            'malls' => 0.01,
            'hospital' => 0.005,
        ];

        $amenityFactor = 1.00;

        foreach ($amenityFactors as $amenity => $factor) {
            $value = $data[$amenity] ?? false;

            if (in_array($value, [true, 1, '1', 'on', 'yes'], true)) {
                $amenityFactor += $factor;
            }
        }

        $fullDeposit = $area
            * $basePricePerMeter
            * $propertyTypeFactor
            * $roomFactor
            * $ageFactor
            * $floorFactor
            * $amenityFactor;

        $fullDeposit = (int) round($fullDeposit);

        $deposit = (int) round(
            $fullDeposit * $depositPercentage
        );

        $remainingDeposit = max(0, $fullDeposit - $deposit);

        $rent = (int) round(
            ($remainingDeposit / 1_000_000) * $conversionRate
        );

        return [
            'full_deposit' => $fullDeposit,
            'deposit' => $deposit,
            'rent' => $rent,
        ];
    }

    private function findSimilarProperties(array $data): array
    {
        $minArea = (int) floor($data['area'] * 0.8);
        $maxArea = (int) ceil($data['area'] * 1.2);

        $baseQuery = Property::query()
            ->where('property_type', $data['propertyType'])
            ->where('usage', $data['usage'])
            ->whereNotNull('total_deposit')
            ->where('total_deposit', '>', 0);


        $properties = (clone $baseQuery)
            ->where('city', $data['city'])
            ->where('neighborhood', $data['neighborhood'])
            ->whereBetween('area', [$minArea, $maxArea])
            ->orderByRaw('ABS(area - ?)', [$data['area']])
            ->orderByRaw(
                'ABS(number_of_rooms - ?)',
                [$data['rooms']]
            )
            ->orderByRaw(
                'ABS(construction_year - ?)',
                [$data['year']]
            )
            ->limit(6)
            ->get();

        if ($properties->isNotEmpty()) {
            return [
                'properties' => $properties,
                'source' => 'neighborhood',
            ];
        }

        $properties = (clone $baseQuery)
            ->where('city', $data['city'])
            ->orderByRaw('ABS(area - ?)', [$data['area']])
            ->orderByRaw(
                'ABS(number_of_rooms - ?)',
                [$data['rooms']]
            )
            ->limit(6)
            ->get();

        if ($properties->isNotEmpty()) {
            return [
                'properties' => $properties,
                'source' => 'city',
            ];
        }

        $properties = (clone $baseQuery)
            ->orderByRaw('ABS(area - ?)', [$data['area']])
            ->orderByRaw(
                'ABS(number_of_rooms - ?)',
                [$data['rooms']]
            )
            ->limit(6)
            ->get();

        return [
            'properties' => $properties,
            'source' => $properties->isNotEmpty()
                ? 'general_market'
                : null,
        ];
    }

    private function formatSimilarProperties(
        Collection $properties
    ): array {
        $depositPercentage = 0.70;
        $conversionRate = 30_000;

        return $properties->map(function ($property) use (
            $depositPercentage,
            $conversionRate
        ) {
            $fullDeposit = (float) $property->total_deposit;

            $deposit = (float) $property->deposit_amount > 0
                ? (float) $property->deposit_amount
                : $fullDeposit * $depositPercentage;

            $rent = (float) $property->rent_amount > 0
                ? (float) $property->rent_amount
                : (
                    max(0, $fullDeposit - $deposit) / 1_000_000
                ) * $conversionRate;

            return [
                'id' => $property->id,
                'area' => $property->area,
                'number_of_rooms' => $property->number_of_rooms,
                'full_deposit' => round($fullDeposit),
                'deposit' => round($deposit),
                'rent' => round($rent),
            ];
        })->values()->all();
    }
}

