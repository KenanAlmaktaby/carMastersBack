<?php

namespace App\Console\Commands;

use App\Models\OffersFromData;
use Illuminate\Console\Command;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class CheckOffersYear extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:check-offers-year';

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
        $offers = OffersFromData::all();

        foreach ($offers as $offer) {
            $createdDate = $offer->created_at;
            $oneYearAgo = now()->subYear();
    
            if ($createdDate->lessThanOrEqualTo($oneYearAgo)) {
                $offer->offer_Status = false;
                $offer->save();
            }
        } 
}
}
