<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Status;

class StatusSeeder extends Seeder
{
    public function run()
    {
        $statuses = [
            ['name' => 'Pending', 'description' => 'Order has been placed but not processed yet', 'type' => 'delivery'],
            ['name' => 'Packaging', 'description' => 'Order is being prepared for shipment', 'type' => 'delivery'],
            ['name' => 'On Delivery', 'description' => 'Order is out for delivery', 'type' => 'delivery'],
            ['name' => 'Delivered', 'description' => 'Order has been successfully delivered', 'type' => 'delivery'],
            ['name' => 'Cancelled', 'description' => 'Order has been cancelled', 'type' => 'delivery'],
            ['name' => 'Pending', 'description' => 'Order has been placed but not processed yet', 'type' => 'pickup'],
            ['name' => 'Packaging', 'description' => 'Order is being prepared for shipment', 'type' => 'pickup'],
            ['name' => 'Ready for Pickup', 'description' => 'Order is ready to be picked up', 'type' => 'pickup'],
            ['name' => 'Picked Up', 'description' => 'Order has been collected by customer', 'type' => 'pickup'],
            ['name' => 'Cancelled', 'description' => 'Order has been cancelled', 'type' => 'pickup'],
        ];

        foreach ($statuses as $status) {
            Status::create($status);
        }
    }
}
