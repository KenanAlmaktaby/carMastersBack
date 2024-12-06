<?php

namespace Database\Seeders;

use App\Models\Status;
use Illuminate\Database\Seeder;

class StatusesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $status = ['Pending', 'Accept', 'Under Preparation', 'Complete', 'Delivered', 'Cancelled'];
        $description = [
            'The order is pending, awaiting admin approval.',
            'The order has been approved by the administrator. Please complete the payment within 24 hours.',
            'The order is being processed.',
            'The order is ready for collection. Please specify the method of collection.',
            'The order was delivered successfully.',
            'The order was canceled by the administrator due to incomplete details/payment or Product out of stock.'
        ];

        for ($i = 0; $i < count($status); $i++) {
            Status::create([
                'name' => $status[$i],
                'description' => $description[$i],
            ]);
        }
    }
}
