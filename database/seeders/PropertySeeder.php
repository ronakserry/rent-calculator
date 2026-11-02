<?php

namespace Database\Seeders;

use App\Models\Property;
use Illuminate\Database\Seeder;

class PropertySeeder extends Seeder
{
    public function run(): void
    {
        $neighborhoods = [
            'astaneh',
            'abivardi',
            'esahagh-beyg',
            'anjire',
            'balakaft',
            'shah',
            'pasdaran',
            'poodenak',
            'joomhoori',
            'javad',
            'dshah',
            'masjed',
            'isf',
            'sarebaq',
            'saredezak',
            'sang',
            'setad',
            'namazi',
            'mollasadra',
            'est',
            'hafez',
            'bahonar',
            'afif',
            'sattar',
            'farhang',
            'qasr',
            'koshkak',
            'golestan',
            'golshan',
            'god',
            'goyum',
            'labeab',
            'meydan',
            'maa',
            'mansourabad',
            'nasrabad',
            'vazirabad',
        ];

        $profiles = [
            [
                'property_type' => 'apartment',
                'area' => 75,
                'rooms' => 1,
                'base_deposit' => 1_200_000_000,
            ],
            [
                'property_type' => 'apartment',
                'area' => 100,
                'rooms' => 2,
                'base_deposit' => 1_700_000_000,
            ],
            [
                'property_type' => 'apartment',
                'area' => 130,
                'rooms' => 3,
                'base_deposit' => 2_300_000_000,
            ],
            [
                'property_type' => 'villa',
                'area' => 180,
                'rooms' => 3,
                'base_deposit' => 3_800_000_000,
            ],
        ];
        $areaOffsets = [-4, 0, 4, 8];

        foreach ($neighborhoods as $neighborhood) {
            foreach ($profiles as $profile) {
                foreach ($areaOffsets as $index => $areaOffset) {
                    $area = $profile['area'] + $areaOffset;
                    $constructionYear = 1398 + $index;

                    $isApartment = $profile['property_type'] === 'apartment';

                    $attributes = [
                        'city' => 'shiraz',
                        'neighborhood' => $neighborhood,
                        'property_type' => $profile['property_type'],
                        'usage' => 'residential',
                        'area' => $area,
                        'number_of_rooms' => $profile['rooms'],
                        'floor' => $isApartment
                            ? (string) ($index + 1)
                            : '1',
                        'construction_year' => $constructionYear,
                    ];

                    $values = [
                        'total_deposit' => $profile['base_deposit']
                            + ($index * 50_000_000),

                        'deposit_amount' => null,
                        'rent_amount' => null,

                        // امکانات نمونه؛ در هر رکورد کمی تفاوت دارند.
                        'has_metro' => in_array($index, [1, 2], true),
                        'has_school' => in_array($index, [0, 2, 3], true),
                        'has_shopping_center' => in_array($index, [1, 3], true),
                        'has_parking' => true,
                        'has_storage' => $isApartment
                            ? in_array($index, [1, 2, 3], true)
                            : false,
                        'has_elevator' => $isApartment
                            && in_array($index, [1, 2, 3], true),
                        'has_hospital' => in_array($index, [0, 3], true),
                        'user_id' => null,
                    ];
                    Property::updateOrCreate(
                        $attributes,
                        $values
                    );
                }
            }
        }
    }
}
