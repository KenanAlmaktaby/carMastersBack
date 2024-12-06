<?php

namespace Database\Seeders;

use App\Models\ExteriorEquipmentModel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ExteriorEquipmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $exterior_equipments = [
            'Power Adjustable Mirrors',
            'Rims',
            'Rear Sensors',
            'LED Lights',
            'Mirror Indicators',
            'Rear Spoiler',
            'Rear Fog Lights',
            'LED Daytime Running Lights',
            'Headlight Height Adjustment',
            'Front Fog Lights',
            'Front Sensors',
            'Smart Entry',
            'Halogen Lights',
            'Panoramic Sunroof',
            'Power Folding Mirrors',
            'Defroster',
            'Rain-Sensing Wipers',
            'Heated Exterior Mirrors',
            'Sunroof',
            'Side Steps',
            'Luggage Compartment Liners',
            'Fender Turn Signal Indicators'
        ];

        foreach ($exterior_equipments as $exterior_equipment) {
            ExteriorEquipmentModel::create([
                'name' => $exterior_equipment,
            ]);
        }
    }
}
