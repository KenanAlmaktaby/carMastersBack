<?php

namespace Database\Seeders;

use App\Models\CarBrandsModel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CarBrandsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $brands = ['KIA','CHANGAN','CHEVROLET' , 'TOYOTA' ];

        foreach ($brands as $brand) {
            CarBrandsModel::create([
                'brand' => $brand,
            ]);
        }
    }
}
