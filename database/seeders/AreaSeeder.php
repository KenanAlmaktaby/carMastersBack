<?php

namespace Database\Seeders;

use App\Models\Area;
use Illuminate\Database\Seeder;

class AreaSeeder extends Seeder
{
    public function run(): void
    {
        $areas = [
            ['name' => 'الرياض', 'delivery_cost' => 20.00],
            ['name' => 'جدة', 'delivery_cost' => 25.00],
            ['name' => 'الدمام', 'delivery_cost' => 30.00],
            ['name' => 'مكة المكرمة', 'delivery_cost' => 25.00],
            ['name' => 'المدينة المنورة', 'delivery_cost' => 30.00],
        ];

        foreach ($areas as $area) {
            Area::create($area);
        }
    }
}
