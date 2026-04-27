<?php

namespace Database\Seeders;

use App\Models\Vehicle;
use Illuminate\Database\Seeder;

class VehicleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $vehicles = [
            [
                'make' => 'Honda',
                'model' => 'Civic',
                'year' => 2023,
                'registration_number' => 'ABC-1234-REG',
                'license_plate' => 'ABC-1234',
                'vehicle_type' => 'Sedan',
                'fuel_type' => 'Petrol',
                'transmission' => 'Automatic',
                'seats' => 5,
                'price_per_day' => 50.00,
                'description' => 'Reliable and efficient sedan',
                'color' => 'Silver',
                'vin' => 'JH2RC5304LM100001',
                'mileage' => 5000,
                'status' => 'available',
            ],
            [
                'make' => 'Toyota',
                'model' => 'Corolla',
                'year' => 2022,
                'registration_number' => 'XYZ-5678-REG',
                'license_plate' => 'XYZ-5678',
                'vehicle_type' => 'Sedan',
                'fuel_type' => 'Petrol',
                'transmission' => 'Automatic',
                'seats' => 5,
                'price_per_day' => 45.00,
                'description' => 'Fuel efficient sedan',
                'color' => 'Black',
                'vin' => 'JTDKB23K820117070',
                'mileage' => 15000,
                'status' => 'available',
            ],
            [
                'make' => 'BMW',
                'model' => '320i',
                'year' => 2023,
                'registration_number' => 'BMW-9001-REG',
                'license_plate' => 'BMW-9001',
                'vehicle_type' => 'Sedan',
                'fuel_type' => 'Petrol',
                'transmission' => 'Automatic',
                'seats' => 5,
                'price_per_day' => 85.00,
                'description' => 'Premium luxury sedan',
                'color' => 'Blue',
                'vin' => 'WBAVA13542A802869',
                'mileage' => 3000,
                'status' => 'rented',
            ],
            [
                'make' => 'Mercedes-Benz',
                'model' => 'C-Class',
                'year' => 2022,
                'registration_number' => 'MERC-2023-REG',
                'license_plate' => 'MERC-2023',
                'vehicle_type' => 'Luxury',
                'fuel_type' => 'Petrol',
                'transmission' => 'Automatic',
                'seats' => 5,
                'price_per_day' => 120.00,
                'description' => 'Luxury sedan with premium features',
                'color' => 'White',
                'vin' => 'WDDHF8CB0CA123456',
                'mileage' => 8000,
                'status' => 'available',
            ],
            [
                'make' => 'Audi',
                'model' => 'A4',
                'year' => 2023,
                'registration_number' => 'AUDI-001-REG',
                'license_plate' => 'AUDI-001',
                'vehicle_type' => 'Sedan',
                'fuel_type' => 'Petrol',
                'transmission' => 'Automatic',
                'seats' => 5,
                'price_per_day' => 95.00,
                'description' => 'Elegant and performance sedan',
                'color' => 'Red',
                'vin' => 'WAUZZZ8K1AA123456',
                'mileage' => 2000,
                'status' => 'available',
            ],
            [
                'make' => 'Ford',
                'model' => 'Mustang',
                'year' => 2023,
                'registration_number' => 'MUST-001-REG',
                'license_plate' => 'MUST-001',
                'vehicle_type' => 'Car',
                'fuel_type' => 'Petrol',
                'transmission' => 'Manual',
                'seats' => 4,
                'price_per_day' => 110.00,
                'description' => 'Powerful sports car',
                'color' => 'Yellow',
                'vin' => '1FA6P8TH0K5123456',
                'mileage' => 1500,
                'status' => 'available',
            ],
            [
                'make' => 'Nissan',
                'model' => 'Altima',
                'year' => 2022,
                'registration_number' => 'NISS-001-REG',
                'license_plate' => 'NISS-001',
                'vehicle_type' => 'Sedan',
                'fuel_type' => 'Petrol',
                'transmission' => 'Automatic',
                'seats' => 5,
                'price_per_day' => 48.00,
                'description' => 'Comfortable mid-size sedan',
                'color' => 'Gray',
                'vin' => '1N4AL3AP7CN123456',
                'mileage' => 22000,
                'status' => 'maintenance',
            ],
        ];

        foreach ($vehicles as $vehicle) {
            Vehicle::create($vehicle);
        }
    }
}
