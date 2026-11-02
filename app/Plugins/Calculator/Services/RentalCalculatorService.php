<?php

namespace App\Plugins\Calculator\Services;

use App\Models\Property;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class RentalCalculatorService
{
    private int $rentRate;

    public function __construct()
    {
        $this->rentRate = (int) config('rentcal.rent_per_million_deposit', 30_000);
    }

    public function calculate(array $data): array
    {
        $factor = $this->calculateFactor($data);
        $similarProperties = $this->findSimilarProperties($data);

        if ($similarProperties->isEmpty()) {
            throw ValidationException::withMessages([
                'property' => ['ملک مشابهی با مشخصات واردشده پیدا نشد. ابتدا اطلاعات ملک‌های مشابه را در سامانه ثبت کنید.'],
            ]);
        }

        $comparisons = $similarProperties->map(function (Property $property) {
            $fullDeposit = $this->getFullDeposit($property);

            if ($fullDeposit <= 0) {
                return null;
            }

            return [
                'id' => $property->id,
                'area' => (int) $property->area,
                'number_of_rooms' => (int) $property->number_of_rooms,
                'full_deposit' => (int) round($fullDeposit),
            ];
        })->filter()->values();

        if ($comparisons->isEmpty()) {
            throw ValidationException::withMessages([
                'property' => ['اطلاعات مالی ملک‌های مشابه کامل نیست.'],
            ]);
        }

        $baseFullDeposit = (float) $comparisons->avg('full_deposit');
        $estimatedFullDeposit = $baseFullDeposit * $factor;
        $estimatedDeposit = $estimatedFullDeposit * 0.70;
        $estimatedRent = (($estimatedFullDeposit - $estimatedDeposit) / 1_000_000) * $this->rentRate;

        return [
            'mode' => 'market_estimation',
            'estimated_full_deposit' => (int) round($estimatedFullDeposit),
            'estimated_deposit' => (int) round($estimatedDeposit),
            'estimated_rent' => (int) round($estimatedRent),
            'base_full_deposit' => (int) round($baseFullDeposit),
            'factor' => round($factor, 3),
            'similar_properties_count' => $comparisons->count(),
            'similar_properties' => $comparisons->all(),
            'message' => 'قیمت بر اساس ملک‌های مشابه و ویژگی‌های انتخاب‌شده تخمین زده شد.',
        ];
    }

    private function getFullDeposit(Property $property): float
    {
        if ($property->total_deposit !== null && (float) $property->total_deposit > 0) {
            return (float) $property->total_deposit;
        }

        $deposit = (float) ($property->deposit_amount ?? 0);
        $rent = (float) ($property->rent_amount ?? 0);

        if ($this->rentRate <= 0 || ($deposit <= 0 && $rent <= 0)) {
            return 0;
        }

        return $deposit + ($rent / $this->rentRate * 1_000_000);
    }

    private function findSimilarProperties(array $data): Collection
    {
        $baseQuery = static function (bool $sameNeighborhood) use ($data) {
            return Property::query()
                ->where('city', $data['city'])
                ->when($sameNeighborhood, fn ($query) => $query->where('neighborhood', $data['neighborhood']))
                ->where('property_type', $data['property_type'])
                ->where('usage', $data['usage'])
                ->where(function ($financialQuery) {
                    $financialQuery->where('total_deposit', '>', 0)
                        ->orWhere(function ($fallbackQuery) {
                            $fallbackQuery->where('deposit_amount', '>', 0)
                                ->orWhere('rent_amount', '>', 0);
                        });
                });
        };

        $limit = (int) config('rentcal.similar_properties_limit', 100);
        $orderResults = static function ($query) use ($data, $limit) {
            return $query
                ->orderByRaw('ABS(area - ?)', [$data['area']])
                ->orderByRaw('ABS(number_of_rooms - ?)', [$data['number_of_rooms']])
                ->orderByRaw('ABS(construction_year - ?)', [$data['construction_year']])
                ->limit($limit)
                ->get();
        };

        // First choice: comparable properties in the selected neighborhood and area range.
        $localMatches = $orderResults(
            $baseQuery(true)->whereBetween('area', [$data['area'] * 0.8, $data['area'] * 1.2])
        );

        if ($localMatches->isNotEmpty()) {
            return $localMatches;
        }

        // If the area range is too narrow, keep the neighborhood and choose its closest properties.
        $neighborhoodMatches = $orderResults($baseQuery(true));

        if ($neighborhoodMatches->isNotEmpty()) {
            return $neighborhoodMatches;
        }

        // Last fallback: use the closest properties in the same city, type and usage.
        return $orderResults($baseQuery(false));
    }

    private function calculateFactor(array $data): float
    {
        $neighborhoodKey = trim($data['city']) . '|' . trim($data['neighborhood']);
        $neighborhoodFactors = config('rentcal.neighborhood_factors', []);
        $factor = (float) ($neighborhoodFactors[$neighborhoodKey]
            ?? config('rentcal.default_neighborhood_factor', 1.0));

        $amenityFactors = config('rentcal.amenity_factors', []);
        foreach ($amenityFactors as $field => $weight) {
            if (! empty($data['amenities'][$field])) {
                $factor += (float) $weight;
            }
        }

        $currentYear = (int) config('rentcal.current_persian_year', 1405);
        $age = max(0, $currentYear - (int) $data['construction_year']);
        $ageReduction = min(
            $age * (float) config('rentcal.building_age_reduction_per_year', 0.005),
            (float) config('rentcal.max_building_age_reduction', 0.15)
        );

        $factor *= (1 - $ageReduction);

        return max(
            (float) config('rentcal.min_factor', 0.5),
            min($factor, (float) config('rentcal.max_factor', 1.5))
        );
    }
}
