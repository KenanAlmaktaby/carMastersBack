<?php

namespace App\Http\Controllers\get;

use App\Http\Controllers\Controller;
use App\Models\Accessories;
use App\Models\CarColors;
use App\Models\CarForSaleSafetyModel;
use App\Models\carsforrent;
use App\Models\CarsForSales;
use App\Models\Colors;
use App\Models\SpareParts;
use Illuminate\Http\Request;

class GetOneObjectController extends Controller
{
//    public function __construct()
//    {
//        $this->middleware('auth:sanctum');
//    }


    //function for api Get car by id
    public function getCarForSaleById(Request $request){
        try{
            $carId = $request->input('carId');
            $car = CarsForSales::with(['carBrand','safetyMeans','comfortSpecifications','Technology','exteriorEquipment'])->find($carId);
            $data = [];
            if ($car){
                $brand = $car->carBrand; // Access the related brand directly
                $brand_name = $brand ? $brand->brand : null;
                $car_colors = CarColors::with('imagesSaleRelation')->where('car_id',$carId)->get();
                if ($car_colors->isEmpty()) {
                    return response()->json(['message' => 'No colors found for this car.'], 404);
                }

                foreach ($car_colors as $car_color){
                    $images = $car_color->imagesSaleRelation;
                    $color_id = $car_color->color_id;
                    $quantity = $car_color->quantity;
                    $color = Colors::find($color_id);
                    foreach ($images as $url){
                        $images_url []= $url->url;
                    }
                    $all_images[]=[
                        'color'=>$color->name,
                        'quantity'=>$quantity,
                        'all_images'=>$images_url
                    ];
                    $images_url = [];
                }

                $data = [
                    'brand'=>$brand_name,
                    'car'=>$car,
                    'images'=>$all_images
                ];
                return response()->json(['status' => 'success','car_data'=>$data],200);
            } else {
                return response()->json(['message' => 'car doesn\'t found'], 401);
            }
        }catch (\Exception $e) {
            return response()->json(['message' => 'server Error'.$e->getMessage()], 500);
        }
    }

    //function for api Get accessory by id
    public function getAccessoryById(Request $request){
        try{
            $accessoryId = $request->input('accessoryId');
            $accessory = Accessories::find($accessoryId);

            if ($accessory){
                $decodedImages = json_decode($accessory->Images, true);
                $features = json_decode($accessory->Features, true);
                return response()->json(['status' => 'success','accessory_data'=>$accessory,'images'=>$decodedImages,'features'=>$features],200);
            } else {
                return response()->json(['message' => 'Accessory doesn\'t found'], 401);
            }
        }catch (\Exception $e) {
            return response()->json(['message' => 'server Error'.$e->getMessage()], 500);
        }
    }

     //function for api Get accessory by id
     public function getSparePartsById(Request $request){
        try{
            $sparepartsId = $request->input('sparepartsId');
            $spareparts = SpareParts::find($sparepartsId);

            if ($spareparts){
                $decodedImages = json_decode($spareparts->Images, true);
                $features = json_decode($spareparts->Features, true);
                return response()->json(['status' => 'success','accessory_data'=>$spareparts,'images'=>$decodedImages,'features'=>$features],200);
            } else {
                return response()->json(['message' => 'Spareparts doesn\'t found'], 401);
            }
        }catch (\Exception $e) {
            return response()->json(['message' => 'server Error'.$e->getMessage()], 500);
        }
    }
        //------ function for api Get car for rent by id
    public function getCarForRentById(Request $request){
        try{
            $carId = $request->input('carId');
            $car = carsforrent::find($carId);

            if ($car){
                $decodedImages = json_decode($car->Images, true);
                return response()->json(['status' => 'success','car_data'=>$car,'images'=>$decodedImages],200);
            } else {
                return response()->json(['message' => 'car doesn\'t found'], 401);
            }
        }catch (\Exception $e) {
            return response()->json(['message' => 'server Error'.$e->getMessage()], 500);
        }
    }
    }

