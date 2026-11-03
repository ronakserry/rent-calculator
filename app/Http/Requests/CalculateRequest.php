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
            'city' => [
                'required',
                'string',
                'max:100',
            ],

            'neighborhood' => [
                'required',
                'string',
                'max:100',
            ],

            'price' => [
                'required',
                'numeric',
                'min:1',
                'max:9000000000000000',
            ],

            // نوع ساختمان
            'propertyType' => [
                'required',
                'string',
                'in:apartment,villa,mall,dormitory',
            ],

            'area' => [
                'required',
                'integer',
                'min:1',
                'max:10000',
            ],

            // نوع کاربری ملک
            'usage' => [
                'required',
                'string',
                'in:residential,commercial,office,doc',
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