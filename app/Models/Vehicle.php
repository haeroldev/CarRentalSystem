<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    protected $fillable = [
        'make',
        'model',
        'year',
        'registration_number',
        'license_plate',
        'vehicle_type',
        'fuel_type',
        'transmission',
        'seats',
        'price_per_day',
        'description',
        'color',
        'vin',
        'mileage',
        'status',
        'image',
    ];

    protected $table = 'vehicles';
}
