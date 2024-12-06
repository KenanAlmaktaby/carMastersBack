<?php

namespace Database\Seeders;

use App\Models\ComfortSpecificationsModel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ComfortSpecificationsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $comforts = [
            'Rear Air Vents',
            'Steering Wheel Controls',
            'Cruise Control',
            'Power Windows',
            'Key Ignition',
            'Manual Air Conditioning',
            'Remote Keyless Entry',
            'Manual Seat Adjustment',
            'ISOFIX Child Seat Anchors',
            'Folding Rear Seats',
            'Keyless (FingerPrint) Start',
            'Fabric Seats',
            'Automatic Air Conditioning',
            'Driving Modes',
            'Power Seat Adjustment',
            'Leather Seats',
            'Voice Commands',
            'Velour Seats',
            'Seat Memory',
            'Seat Cooling/Heating',
            'Remote Start',
            'Eco Fuel Saving',
            'Rear Armrest',
            'Fabric and Leather Seats',
            'Electronic Gear Shift',
            'Rear Air Conditioning Control',
            'Paddle Shifters',
            'Auto-Dimming Interior Mirrors',
            'Electric Curtains'
        ];

        foreach ($comforts as $comfort) {
            ComfortSpecificationsModel::create([
                'name' => $comfort,
            ]);
        }
    }
}
