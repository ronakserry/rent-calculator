<?php

namespace App\Plugins\Calculator\Services;

class RentalCalculatorService
{
    private int $rentRate;

    public function __construct()
    {
        $this->rentRate = (int) config(
            'rentcal.rent_per_million_deposit',
            30000
        );
    }

    public function calculate(array $data): array
    {
        $basePrice = (float) ($data['price'] ?? 0);

        if ($basePrice <= 0) {
            throw new \InvalidArgumentException(
                'قیمت واردشده معتبر نیست.'
            );
        }

        $factor = $this->calculateFactor($data);

        $estimatedFullDeposit = $basePrice * $factor;

        $estimatedDeposit = $estimatedFullDeposit * 0.70;

        $estimatedRent = (
            ($estimatedFullDeposit - $estimatedDeposit) / 1000000
        ) * $this->rentRate;

        return [
            'mode' => 'form_input_estimation',

            'estimated_full_deposit' => (int) round(
                $estimatedFullDeposit
            ),

            'estimated_deposit' => (int) round(
                $estimatedDeposit
            ),

            'estimated_rent' => (int) round(
                $estimatedRent
            ),

            'base_full_deposit' => (int) round(
                $basePrice
            ),

            'factor' => round($factor, 3),

            'similar_properties_count' => 0,

            'similar_properties' => [],

            'message' => 'قیمت بر اساس اطلاعات واردشده در فرم و ضرایب محله، امکانات و سال ساخت محاسبه شد.',
        ];
    }

    private function calculateFactor(array $data): float
    {

        $city = trim((string) ($data['city'] ?? ''));

        $neighborhood = trim(
            (string) ($data['neighborhood'] ?? '')
        );

        $neighborhoodKey = $city . '|' . $neighborhood;

        $neighborhoodFactors = config(
            'rentcal.neighborhood_factors',
            []
        );

        $factor = (float) (
            $neighborhoodFactors[$neighborhoodKey]
            ?? config(
                'rentcal.default_neighborhood_factor',
                1.0
            )
        );

        $amenityFactors = config(
            'rentcal.amenity_factors',
            []
        );

        $amenities = $data['amenities'] ?? [];

        foreach ($amenityFactors as $field => $weight) {
            if (
                filter_var(
                    $amenities[$field] ?? false,
                    FILTER_VALIDATE_BOOLEAN
                )
            ) {
                $factor += (float) $weight;
            }
        }

        $currentYear = (int) config(
            'rentcal.current_persian_year',
            1405
        );

        $constructionYear = (int) (
            $data['construction_year']
            ?? $data['year']
            ?? 0
        );

        if (
            $constructionYear < 1300
            || $constructionYear > $currentYear
        ) {
            throw new \InvalidArgumentException(
                'سال ساخت واردشده معتبر نیست.'
            );
        }
        $age = max(
            0,
            $currentYear - $constructionYear
        );

        $ageReduction = min(
            $age * (float) config(
                'rentcal.building_age_reduction_per_year',
                0.005
            ),
            (float) config(
                'rentcal.max_building_age_reduction',
                0.15
            )
        );

        $factor *= (1 - $ageReduction);

        return max(
            (float) config('rentcal.min_factor', 0.5),
            min(
                $factor,
                (float) config('rentcal.max_factor', 1.5)
            )
        );
    }
}
