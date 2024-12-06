<?php

namespace Database\Seeders;

use App\Models\Colors;
use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;


class ColorsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $colors = ['Red', 'Blue', 'Green', 'Yellow','Brown','Black','White','Grey','Pink','Purple','Silver',
        'Burgundy','Light Blue','Dark Blue','Light Gray','Dark Gray','Beige','OLive','Bronze'];

        foreach ($colors as $colorName) {
            Colors::create([
                'name' => $colorName,
            ]);
        }

    }
}
