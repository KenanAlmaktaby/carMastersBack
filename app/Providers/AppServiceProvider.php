<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Eloquent\Relations\Relation;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }



    public function boot()
    {
        Relation::morphMap([
            'car' => \App\Models\CarsForSales::class,
            'accessory' => \App\Models\Accessories::class,
            'spare_part' => \App\Models\SpareParts::class,
            'offer' => \App\Models\CarsForSales::class,
        ]);
    }

}
