<?php

namespace App\Console;


use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected $commands = [
        \App\Console\Commands\OfferDiscount::class,
        \App\Console\Commands\CheckOffersYear::class,
    ];




    protected function schedule(Schedule $schedule): void
    {
        $schedule->command('discount:offer')->everySecond();
        $schedule->command('app:check-offers-year')->everySecond();
    }

    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');
        require base_path('routes/console.php');
    }
}
