<?php

namespace App\Console\Commands;
use App\Models\CarsForSales;
use Illuminate\Console\Command;

class OfferDiscount extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'discount:offer';
    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $cars = CarsForSales::where('created_at', '<=', now()->subYear())->get();

        foreach ($cars as $car) {
            $yearsSinceCreation = $car->created_at->diffInYears(now());
            $priceInt = (int) str_replace(',', '', $car->price);
            if ($yearsSinceCreation >= 2) {
                $car->Discount = $priceInt - ($priceInt * 0.1);
                $car->discount_value = '10%';
            } elseif ($yearsSinceCreation >= 1) {
                $car->Discount = $priceInt - ($priceInt * 0.05);
                $car->discount_value = '5%';
            }

            $car->save();
        }
    }
}
