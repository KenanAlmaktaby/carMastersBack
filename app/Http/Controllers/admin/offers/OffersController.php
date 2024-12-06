<?php
namespace App\Http\Controllers\admin\offers;

use App\Http\Controllers\Controller;
use App\Models\CarsForSales;
use App\Models\OffersFromData;
use Exception;
use Illuminate\Support\Facades\DB;


Class OffersController extends Controller {

//    public function __construct()
//    {
//        $this->middleware('auth:sanctum');
//    }

    function saveCarsWithDiscount()
    {
        $carsWithDiscount = DB::table('cars_for_sales')
            ->where('Discount', '!=', 0.00)
            ->where('offer_Status', 0)
            ->where('deleted_at',null)
            ->get();

        $carIds = $carsWithDiscount->pluck('id')->toArray();

        $carInformation = [];

        foreach ($carIds as $carId) {
            $car = CarsForSales::find($carId);
//            $decodedImages = json_decode($car->Images, true);

            $existingOffer = DB::table('offers_from_data')
                ->where('car_for_sale_id', $carId)
                ->first();

            if ($existingOffer) {
                DB::table('offers_from_data')
                    ->where('car_for_sale_id', $carId)
                    ->update([
                        'offer_Status' => false,
                        'updated_at' => now(),
                    ]);
            } else {
                DB::table('offers_from_data')->insert([
                    'car_for_sale_id' => $carId,
                    'offer_Status' => false,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $carInformation[] = [
                'car' => $car,
//                'images' => $decodedImages,
            ];
        }

        return response()->json($carInformation);
    }


    function acceptanceAdmin(int $carId)
    {
        try {
            $car = DB::table('cars_for_sales')
                ->where('id', $carId)
                ->where('Discount', '!=', 0.00)
                ->where('offer_Status', 0)
                ->first();

            if (!$car) {
                return response()->json(['message' => 'Car not found'], 404);
            } else {
                DB::table('cars_for_sales')
                    ->where('id', $carId)
                    ->update(['offer_Status' => true]);

                DB::table('offers_from_data')
                    ->where('car_for_sale_id', $carId)
                    ->update(['offer_Status' => true]);
            }

            return response()->json(['message' => 'The case has been successfully modified. It will be presented to users.'], 200);
        } catch (Exception $ex) {
            return response()->json(['error' => $ex->getMessage()], 500);
        }
    }

    function getofferuser(){

        {
            $offers = OffersFromData::where('offer_Status', true)->get();
            $carInformation = [];

            foreach ($offers as $offer) {
                $carForSaleId = $offer->car_for_sale_id;
                $car = CarsForSales::find($carForSaleId);

                if ($car) {
//                    $decodedImages = json_decode($car->Images, true);
                    $carInformation[] = [
                        'car' => $car,
//                        'images'=> $decodedImages,
                        'offer_Status' => $offer->offer_Status,
                    ];
                }
            }

            return response()->json($carInformation, 200);


        }
    }
    public function checkCarStatus()
    {
        $car = CarsForSales::join('offers_from_data', 'cars_for_sales.car_id', '=', 'offers_from_data.car_id')
            ->where('cars_for_sales.offer_Status', 1)
            ->where('offers_from_data.offer_Status', 0)
            ->first();

        if ($car) {
// Update the offer status to false in both tables
            $car->offer_Status = 0;
            $car->save();

            $car->offersFromData->offer_Status = 1;
            $car->offersFromData->save();

            return 'Car offer status updated successfully.';
        } else {
            return 'No car found with the specified conditions.';
        }
    }
}
