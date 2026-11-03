<?php

namespace App\Http\Controllers;

use App\Core\Core;
use App\Core\PluginManager;
use App\Http\Requests\CalculateRequest;
use App\Models\Property;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Collection;

class CalculatorController extends Controller
{
    public function __invoke(
        CalculateRequest $request,
        PluginManager $plugins,
        Core $core
    ): JsonResponse {

        if (!$plugins->isEnabled('calculator')) {
            return response()->json([
                'success' => false,
                'message' => 'پلاگین محاسبه‌گر غیرفعال است. ابتدا آن را از بخش Add فعال کنید.',
            ], 403);
        }

        $data = $request->validated();

        $data['amenities'] = $data['amenities'] ?? [];

        $data['location_factor'] = 1.0;

        if ($plugins->isEnabled('location')) {

            $location = $core->execute(
                'location.factor',
                [
                    'city' => $data['city'],
                    'neighborhood' => $data['neighborhood'],
                ]
            );

            $data['location_factor'] = (float) (
                $location['factor'] ?? 1.0
            );
        }

        $estimate = $core->execute(
            'calculator.calculate',
            $data
        );

        $similarProperties = $plugins->isEnabled('similar-properties')
            ? $this->findSimilarProperties($data)
            : collect();

        return response()->json([
            'success' => true,

            'found' => $similarProperties->isNotEmpty(),

            'message' => !$plugins->isEnabled('similar-properties')
                ? 'محاسبه انجام شد؛ مقایسه املاک مشابه غیرفعال است.'
                : (
                    $similarProperties->isNotEmpty()
                        ? 'محاسبه انجام شد و املاک مشابه نیز پیدا شدند.'
                        : 'محاسبه انجام شد؛ ملک مشابهی در دیتابیس پیدا نشد.'
                ),

            'estimated_full_deposit' => $estimate['estimated_full_deposit'],

            'estimated_deposit' => $estimate['estimated_deposit'],

            'estimated_rent' => $estimate['estimated_rent'],

            'factor' => $estimate['factor'],

            'similar_properties' => $this->formatSimilarProperties(
                $similarProperties
            ),

            'estimate_source' => 'current_form_input',

            'similar_properties_source' => $similarProperties->isNotEmpty()
                ? 'database_comparison_only'
                : null,
        ]);
    }

    private function findSimilarProperties(array $data): Collection
    {
        $area = (int) $data['area'];

        $minArea = max(
            1,
            (int) floor($area * 0.8)
        );

        $maxArea = (int) ceil($area * 1.2);

        $query = Property::query()
            ->where('property_type', $data['propertyType'])
            ->where('usage', $data['usage'])
            ->whereNotNull('total_deposit')
            ->where('total_deposit', '>', 0)
            ->whereBetween('area', [$minArea, $maxArea]);

        $sameNeighborhood = (clone $query)
            ->where('city', $data['city'])
            ->where('neighborhood', $data['neighborhood'])
            ->orderByRaw('ABS(area - ?)', [$area])
            ->orderByRaw(
                'ABS(number_of_rooms - ?)',
                [(int) $data['rooms']]
            )
            ->limit(6)
            ->get();

        if ($sameNeighborhood->isNotEmpty()) {
            return $sameNeighborhood;
        }

        $sameCity = (clone $query)
            ->where('city', $data['city'])
            ->orderByRaw('ABS(area - ?)', [$area])
            ->orderByRaw(
                'ABS(number_of_rooms - ?)',
                [(int) $data['rooms']]
            )
            ->limit(6)
            ->get();

        if ($sameCity->isNotEmpty()) {
            return $sameCity;
        }

        return (clone $query)
            ->orderByRaw('ABS(area - ?)', [$area])
            ->orderByRaw(
                'ABS(number_of_rooms - ?)',
                [(int) $data['rooms']]
            )
            ->limit(6)
            ->get();
    }

    private function formatSimilarProperties(
        Collection $properties
    ): array {

        return $properties->map(function (Property $property): array {

            $fullDeposit = (float) $property->total_deposit;

            $deposit = (float) $property->deposit_amount > 0
                ? (float) $property->deposit_amount
                : $fullDeposit * 0.70;

            $rent = (float) $property->rent_amount > 0
                ? (float) $property->rent_amount
                : (
                    max(0, $fullDeposit - $deposit) / 1000000
                ) * (int) config(
                    'rentcal.rent_per_million_deposit',
                    30000
                );

            return [
                'id' => $property->id,
                'area' => $property->area,
                'number_of_rooms' => $property->number_of_rooms,
                'full_deposit' => (int) round($fullDeposit),
                'deposit' => (int) round($deposit),
                'rent' => (int) round($rent),
            ];

        })->values()->all();
    }
}