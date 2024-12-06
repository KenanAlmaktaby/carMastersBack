<?php

namespace Database\Seeders;

use App\Models\TechnologyModel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TechnologySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $technologies = [
            'Bluetooth',
            'USB Port',
            'Power Outlets',
            'Radio',
            'Rear Camera',
            'Media Display',
            'Apple CarPlay',
            'Android Auto',
            'AUX Port',
            'Wireless Charger',
            'Navigation System / Maps',
            '360-Degree Camera',
            'Parking Assist',
            'Smartphone Screen Mirroring',
            'Side Camera'
        ];

        foreach ($technologies as $technology) {
            TechnologyModel::create([
                'name' => $technology,
            ]);
        }
    }
}
