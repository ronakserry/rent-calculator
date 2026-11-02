<?php

return [
    'rent_per_million_deposit' => (int) env('RENT_PER_MILLION_DEPOSIT', 30_000),
    'current_persian_year' => (int) env('RENTCAL_CURRENT_PERSIAN_YEAR', 1405),
    'default_neighborhood_factor' => 1.0,
    'neighborhood_factors' => [],
    'amenity_factors' => [
        'has_metro' => 0.01,
        'has_school' => 0.005,
        'has_shopping_center' => 0.01,
        'has_parking' => 0.02,
        'has_storage' => 0.01,
        'has_elevator' => 0.02,
        'has_hospital' => 0.005,
    ],
    'building_age_reduction_per_year' => 0.005,
    'max_building_age_reduction' => 0.15,
    'min_factor' => 0.5,
    'max_factor' => 1.5,
    'similar_properties_limit' => 100,
];
