<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CalculateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'city' => ['required', 'string', 'max:100'],

            'neighborhood' => ['required', 'string', 'max:100'],

            'price' => [
                'required',
                'numeric',
                'min:1',
                'max:9000000000000000',
            ],

            'propertyType' => [
                'required',
                'in:apartment,villa,house',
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
                'max:200',
            ],

            'year' => [
                'required',
                'integer',
                'min:1300',
                'max:1405',
            ],

            'amenities' => [
                'sometimes',
                'array',
            ],

            'amenities.metro' => [
                'sometimes',
                'boolean',
            ],

            'amenities.school' => [
                'sometimes',
                'boolean',
            ],

            'amenities.malls' => [
                'sometimes',
                'boolean',
            ],

            'amenities.parking' => [
                'sometimes',
                'boolean',
            ],

            'amenities.storage' => [
                'sometimes',
                'boolean',
            ],

            'amenities.elevator' => [
                'sometimes',
                'boolean',
            ],

            'amenities.hospital' => [
                'sometimes',
                'boolean',
            ],
        ];
    }
}