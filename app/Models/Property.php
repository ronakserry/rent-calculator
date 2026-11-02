<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'is_seeded',
        'city',
        'neighborhood',
        'property_type',
        'input_price',
        'area',
        'number_of_rooms',
        'usage',
        'floor',
        'construction_year',
        'has_metro',
        'has_school',
        'has_shopping_center',
        'has_parking',
        'has_storage',
        'has_elevator',
        'has_hospital',
        'total_deposit',
        'deposit_amount',
        'rent_amount',
    ];

    protected $casts = [
        'area' => 'integer',
        'is_seeded' => 'boolean',
        'number_of_rooms' => 'integer',
        'construction_year' => 'integer',
        'has_metro' => 'boolean',
        'has_school' => 'boolean',
        'has_shopping_center' => 'boolean',
        'has_parking' => 'boolean',
        'has_storage' => 'boolean',
        'has_elevator' => 'boolean',
        'has_hospital' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
