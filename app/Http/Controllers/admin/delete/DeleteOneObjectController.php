<?php

namespace App\Http\Controllers\admin\delete;

use App\Http\Controllers\Controller;
use App\Models\Accessories;
use App\Models\CarColors;
use App\Models\CarForSaleComfortModel;
use App\Models\CarForSaleExteriorEquipmentModel;
use App\Models\CarForSaleSafetyModel;
use App\Models\CarForSaleTechnologyModel;
use App\Models\carsforrent;
use App\Models\CarsForSales;
use App\Models\SpareParts;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class DeleteOneObjectController extends Controller
{
//    public function __construct()
//    {
//        $this->middleware('auth:sanctum');
//    }


    public function deleteCarForSaleById($carId)
    {
        try {

            $car = CarsForSales::find($carId);

            if (!$car) {
                return response()->json(['message' => 'Car not found'], 404);
            }

            $car->delete();

            return response()->json(['message' => 'Car deleted successfully']);
        }catch (\Exception $e){
            return response()->json(['message' =>'Server Error'],500);
        }
    }

    public function deleteCarSaleSafety($car_id,$safety_id){
        try {

            $car = CarsForSales::find($car_id);

            if (!$car) {
                return response()->json(['state'=>'car error','message' => 'Car not found'], 404);
            }
            $carSafety = CarForSaleSafetyModel::where('car_sale_id', $car_id)
                ->where('safety_id', $safety_id)
                ->first();
            if(!$carSafety){
                return response()->json(['state'=>'safety error','message' => 'Safety not found.'], 404);
            }
            $carSafety->delete();

            return response()->json(['message' => 'Deleted successfully'],200);
        }catch (\Exception $e){
            return response()->json(['message' =>'Server Error'.$e->getMessage()],500);
        }
    }

    public function deleteCarSaleComfort($car_id,$comfort_id){
        try {

            $car = CarsForSales::find($car_id);

            if (!$car) {
                return response()->json(['state'=>'car error','message' => 'Car not found'], 404);
            }
            $carComfort = CarForSaleComfortModel::where('car_sale_id', $car_id)
                ->where('comfort_id', $comfort_id)
                ->first();
            if(!$carComfort){
                return response()->json(['state'=>'comfort error','message' => 'Comfort specification not found.'], 404);
            }
            $carComfort->delete();

            return response()->json(['message' => 'Deleted successfully'],200);
        }catch (\Exception $e){
            return response()->json(['message' =>'Server Error'.$e->getMessage()],500);
        }
    }

    public function deleteCarSaleTechnology($car_id,$technology_id){
        try {

            $car = CarsForSales::find($car_id);

            if (!$car) {
                return response()->json(['state'=>'car error','message' => 'Car not found'], 404);
            }
            $carTechnology = CarForSaleTechnologyModel::where('car_sale_id', $car_id)
                ->where('technology_id', $technology_id)
                ->first();
            if(!$carTechnology){
                return response()->json(['state'=>'technology error','message' => 'Technology not found.'], 404);
            }
            $carTechnology->delete();

            return response()->json(['message' => 'Deleted successfully'],200);
        }catch (\Exception $e){
            return response()->json(['message' =>'Server Error'.$e->getMessage()],500);
        }
    }

    public function deleteCarSaleExterior($car_id,$exterior_equipment_id){
        try {

            $car = CarsForSales::find($car_id);

            if (!$car) {
                return response()->json(['state'=>'car error','message' => 'Car not found'], 404);
            }
            $carExterior = CarForSaleExteriorEquipmentModel::where('car_sale_id', $car_id)
                ->where('exterior_equipment_id', $exterior_equipment_id)
                ->first();
            if(!$carExterior){
                return response()->json(['state'=>'exterior error','message' => 'Exterior equipment not found.'], 404);
            }
            $carExterior->delete();

            return response()->json(['message' => 'Deleted successfully'],200);
        }catch (\Exception $e){
            return response()->json(['message' =>'Server Error'.$e->getMessage()],500);
        }
    }

    public function deleteAccessoryById($accessoryId)
    {
        $accessory = Accessories::find($accessoryId);

        if (!$accessory) {
            return response()->json(['message' => 'Accessory not found'], 404);
        }

        $accessory->delete();

        return response()->json(['message' => 'Accessory deleted successfully']);
    }

    public function deleteCarForRentById($carId)
    {
        $car = carsforrent::find($carId);

        if (!$car) {
            return response()->json(['message' => 'Car not found'], 404);
        }

        $car->delete();

        return response()->json(['message' => 'Car deleted successfully']);
    }

    public function deleteSparePartsById($carId)
    {
        $car = SpareParts::find($carId);

        if (!$car) {
            return response()->json(['message' => 'SpareParts not found'], 404);
        }

        $car->delete();

        return response()->json(['message' => 'SpareParts deleted successfully']);
    }
}
