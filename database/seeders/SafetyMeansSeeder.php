<?php

namespace Database\Seeders;

use App\Models\SafetyMeansModel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SafetyMeansSeeder extends Seeder
{

    public function run(): void
    {
        $safety_means = [
            'Front Airbags',
            'ABS Brakes',
            'Central Locking',
            'Tire Pressure Monitoring',
            'Electronic Stability Program (ESP)',
            'Brake Assist (BA)',
            'Hill Start Assist (HAC)',
            'Seatbelts',
            'Traction Control System (TRC)',
            'Sensor Control',
            'Electronic Brake force Distribution (EBD)',
            'Hill Descent Control (HDC)',
            'Side Airbags',
            'Blind Spot Alert',
            'Lane Departure Warning',
            'Electronic Parking Brake',
            'Forward Collision Warning',
            'Radar'
        ];

        foreach ($safety_means as $safety) {
            SafetyMeansModel::create([
                'name' => $safety,
            ]);
        }
    }
}
