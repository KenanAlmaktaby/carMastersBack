<?php

namespace App\Http\Controllers\get;

use App\Http\Controllers\Controller;
use App\Models\Accessories;
use App\Models\AccessoriesColors;
use App\Models\carcolors;
use App\Models\CarsForSales;
use App\Models\Colors;
use Illuminate\Http\Request;


class GetColorsController extends Controller
{
//    public function __construct()
//    {
//        $this->middleware('auth:sanctum');
//    }

    //Helper function
    public function getCarColorsByCarId($carId){
        $existingCar = CarsForSales::find($carId);
        if($existingCar){
            $carColorArray = carcolors::where('car_id', $existingCar->id)->get();
            foreach ($carColorArray as $carColorObject){
              $colorsArray[] = Colors::where('id' ,$carColorObject->color_id)->first();
            }
            return response()->json(['message'=> 'get car colors done' , 'colors'=>$colorsArray],200)->original;
        }else{
            return response()->json(['message'=>  'car doesn\'t found'] ,401);
        }
    }

    //function for api Get Colors by car id
    public function getColorsByCarId(Request $request){
        try{
            $carId = $request->input('carId');
            $existingCar = CarsForSales::find($carId);

            if ($existingCar) {
                $carColorArray = CarColors::where('car_id', $existingCar->id)->get();
                if($carColorArray->isNotEmpty()) {
                    foreach ($carColorArray as $carColorObject) {
                        $color = Colors::where('id', $carColorObject->color_id)->first();
                        $color_id = $color->id;
                        $name = $color->name;
                        $quantity = $carColorObject->quantity;
                        $colorsArray[] = [
                            'id'=>$color_id,
                            'name'=>$name,
                            'quantity'=>$quantity,
                        ];
                    }
                    return response()->json(['message' => 'get car colors done', 'colors' => $colorsArray], 200)->original;
                }else{
                    return response()->json(['message' => 'car doesn\'t have colors'], 401);
                }
            } else {
                return response()->json(['message' => 'car doesn\'t found'], 422);
            }
        }catch (\Exception $e) {
            return response()->json(['message' => 'server Error'.$e->getMessage()], 500);
        }
    }

    //helper function
    public function getAccessoryColorsByAccessoryId($accessoryId){
        $existingAccessory = Accessories::find($accessoryId);
        if($existingAccessory){
            $accessoryColorArray = AccessoriesColors::where('accessory_id', $existingAccessory->id)->get();
            foreach ( $accessoryColorArray as $accessoryColorObject){
                $colorsArray[] = colors::where('id' ,$accessoryColorObject->color_id)->first();
            }
            return response()->json(['message'=> 'get accessory colors done' , 'colors'=>$colorsArray],200)->original;
        }else{
            return response()->json(['message'=>  'accessory doesn\'t found'] ,401);
        }
    }

    //function for api Get Colors by accessory id
    public function getColorsByAccessoryId(Request $request){
        try{
            $accessoryId = $request->input('accessoryId');
            $existingAccessory = Accessories::find($accessoryId);

            if ($existingAccessory) {
                $accessoryColorArray = AccessoriesColors::where('accessory_id', $existingAccessory->id)->get();
                if($accessoryColorArray->isNotEmpty()) {
                    foreach ($accessoryColorArray as $AccessoryColorObject) {
                        $color = Colors::where('id', $AccessoryColorObject->color_id)->first();
                        $color_id = $color->id;
                        $name = $color->name;
                        $quantity = $AccessoryColorObject->quantity;
                        $colorsArray[] = [
                            'id'=>$color_id,
                            'name'=>$name,
                            'quantity'=>$quantity,
                        ];
                    }
                    return response()->json(['message' => 'get Accessory colors done', 'colors' => $colorsArray ], 200)->original;
                }else{
                    return response()->json(['message' => 'Accessory doesn\'t have colors'], 401);
                }
            } else {
                return response()->json(['message' => 'Accessory doesn\'t found'], 422);
            }
        }catch (\Exception $e) {
            return response()->json(['message' => 'server Error'.$e->getMessage()], 500);
        }
    }
}
