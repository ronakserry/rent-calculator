<?php

namespace Tests\Feature;

use App\Models\Property;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CalculatorPluginTest extends TestCase
{
    use RefreshDatabase;

    public function test_calculation_endpoint_dispatches_through_the_registered_plugin(): void
    {
        Property::query()->create([
            'city' => 'shiraz',
            'neighborhood' => 'astaneh',
            'property_type' => 'apartment',
            'usage' => 'residential',
            'area' => 100,
            'number_of_rooms' => 2,
            'floor' => '2',
            'construction_year' => 1400,
            'total_deposit' => 1_000_000_000,
        ]);

        $response = $this->postJson('/calculate', [
            'city' => 'shiraz',
            'neighborhood' => 'astaneh',
            'price' => 1,
            'propertyType' => 'apartment',
            'area' => 100,
            'usage' => 'residential',
            'rooms' => 2,
            'floor' => 2,
            'year' => 1400,
            'amenities' => ['parking' => true],
        ]);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('found', true)
            ->assertJsonPath('estimate_source', 'market_estimation')
            ->assertJsonStructure([
                'estimated_full_deposit',
                'estimated_deposit',
                'estimated_rent',
                'similar_properties.0.number_of_rooms',
            ]);
    }
}
