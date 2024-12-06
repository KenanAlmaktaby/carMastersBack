<?php

namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;


class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::create([
            'first_name' => 'Ahmad',
            'last_name' => 'freha',
            'email' => 'admin@example.com',
            'phone_number' => '123456789',
            'password' => bcrypt('Ahmad1234'),
            'Account_Type' => 'admin',
           
        ]);
        
    }
}
