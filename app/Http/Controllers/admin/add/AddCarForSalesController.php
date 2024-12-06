<?php

namespace App\Http\Controllers\admin\add;


use App\Http\Controllers\Controller;
use App\Http\Controllers\get\GetColorsController;
use App\Models\CarColors;
use App\Models\CarForSaleComfortModel;
use App\Models\CarForSaleExteriorEquipmentModel;
use App\Models\CarForSaleImagesModel;
use App\Models\CarForSaleSafetyModel;
use App\Models\CarForSaleTechnologyModel;
use App\Models\CarsForSales;
use App\Models\Colors;
use App\Models\ComfortSpecificationsModel;
use App\Models\ExteriorEquipmentModel;
use App\Models\SafetyMeansModel;
use App\Models\TechnologyModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class AddCarForSalesController extends Controller
{
//    public function __construct()
//    {
//        $this->middleware('auth:sanctum');
//    }

    public function addCarForSale(Request $request)
    {
        // Validate the request
        $validator = Validator::make($request->all(), [
            'Car_Brand_Id'=>'required|integer',
            'Model' => 'required|string',
            'Type' => 'required|string',
            'Car_Class' => 'required|string',
            'Car_Transmission' => 'required|string',
            'Propulsion_Type' => 'required|string',
            'Engine_Type' => 'required|string',
            'Engine_Size' => 'required|string',
            'Fuel_Tank_Capacity' => 'required|string',
            'Fuel_Type'=>'required|string',
            'Fuel_Economy' => 'required|string',
            'Number_Of_Seats' => 'required|string',
            'Agency_Warranty' => 'required|string',
            'Price' =>'required|string',

        ]);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()], 400);
        }

        try {

            $existingCar = CarsForSales::where('Car_Brand_Id', $request->input('Car_Brand_Id'))
                ->where('Model', $request->input('Model'))
                ->where('Type', $request->input('Type'))
                ->where('Car_Class', $request->input('Car_Class'))
                ->where('Price', $request->input('Price'))
                ->first();


            if ($existingCar) {
                return response()->json(['status'=>false,
                    'message' => 'Car already exists, you can modify its information',], 422);
            }

            $price = str_replace(',', '', $request->input('Price')); // Remove commas
            $deposit_calculate = (float)$price * 0.2;
            $formatted_deposit = number_format($deposit_calculate, 2, '.', ',');
            // Create a new instance of the CarForRent model
            $car = new CarsForSales();
            $car->Car_Brand_Id = $request->input('Car_Brand_Id');
            $car->Model = $request->input('Model');
            $car->Type = $request->input('Type');
            $car->Car_Class = $request->input('Car_Class');
            $car->Car_Transmission = $request->input('Car_Transmission');
            $car->Propulsion_Type = $request->input('Propulsion_Type');
            $car->Engine_Type = $request->input('Engine_Type');
            $car->Engine_Size = $request->input('Engine_Size');
            $car->Fuel_Tank_Capacity = $request->input('Fuel_Tank_Capacity');
            $car->Fuel_Type= $request->input('Fuel_Type');
            $car->Fuel_Economy= $request->input('Fuel_Economy');
            $car->Number_Of_Seats= $request->input('Number_Of_Seats');
            $car->Agency_Warranty= $request->input('Agency_Warranty');
//            $car->Number_Of_Cars= $request->input('Number_Of_Cars');
            $car->Deposit_Amount = $formatted_deposit;
            $car->Price = $request->input('Price');

            $car->save();

            // Redirect or return a response
            return response()->json(['message' => 'Car added successfully','data'=>$car], 200);
        } catch (\Exception $e) {
            // Handle the exception and redirect or return a response
            return response()->json(['message' => 'Failed to add the car: '.$e->getMessage()], 500);
        }
    }

    public function addCarSaleColorsAndImages(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'carId'=>'required|integer',
            'color' => 'required|string',
            'quantity' => 'required|integer',
            'Images' => 'array',
            'Images.*' => 'required|array',
            'Images.*.*' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()], 400);
        }

        try {
            $carId = $request->input('carId');
            $color = $request->input('color');
            $quantity = $request->input('quantity');
            $images = $request->input('Images');
            $imageFiles = [];
            $i = 1;

            $car = CarsForSales::where('id', $carId)->first();
            if (!$car) {
                return response()->json(['state' => 'Car Error', 'message' => 'Car not found'], 404);
            }
            // Search for the color based on the colorName
            $color_obj = Colors::where('name', $color)->first();

            if (!$color_obj) {
                return response()->json(['state' => 'Color Error', 'message' => 'Color  not found: ' . $color], 404);
            }

            $colorId = $color_obj->id;
            $data = [];


            $existingCarColor = CarColors::where('car_id', $carId)->where('color_id', $colorId)->first();
            if ($existingCarColor) {

                return response()->json(['message' => 'car already has the color with name: ' . $color], 422);
            }

            $carColor = new carcolors;
            $carColor->car_id = $carId;
            $carColor->color_id = $colorId;
            $carColor->quantity = $quantity;
            $carColor->save();

            $carColorId = $carColor->id;

            $totalQuantity = DB::table('car_colors')
                ->where('car_id', $carId)
                ->sum('quantity');


            DB::table('cars_for_sales')
                ->where('id', $carId)
                ->update(['Number_Of_Cars' => $totalQuantity]);


            foreach ($images as $image) {
                $imageData = pack('C*', ...$image);
                $imageName = 'image_' . uniqid() . '.jpg';
                $imageFiles[] = [
                    'index' => $i,
                    'name' => $imageName,
                    'image' => $imageData
                ];
                $i++;
            }

            $storedImages = [];
            $j = 1;
            foreach ($imageFiles as $imageFile) {
                $fileIndex = $imageFile['index'];
                $fileName = $imageFile['name'];
                $fileContent = $imageFile['image'];

                $filePath = '/images/carsForSales/' . $fileName;
                Storage::disk('public')->put($filePath, $fileContent);

                $imageUrl = asset('storage' . $filePath);

                $storedImages[] = [
                    'index' => $fileIndex,
                    'name' => $fileName,
                    'image_url' => $imageUrl
                ];

                $URL_Images[] = $imageUrl;
                CarForSaleImagesModel::create([
                    'car_color_id' => $carColorId,
                    'url' => $imageUrl,
                ]);
            }

            $data[] = [
                'car_id' => $carId,
                'color_id' => $colorId,
                'color_name' => $color,
                'quantity' => $quantity,
                'images' => $URL_Images,
                'all_q' => $totalQuantity
            ];

            return response()->json(['message' => 'Information added successfully.', 'data' => $data]);
        }catch (\Exception $e) {

            return response()->json(['message' => 'Server Error '.$e->getMessage()], 500);
        }
    }

    public function addCarSaleSafetyMeans(Request $request){
        $validator = Validator::make($request->all(), [
            'carId'=>'required|integer',
            'safetyMeansArray' => 'array',
            'safetyMeansArray.*' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()], 400);
        }
        try {
            $carId = $request->input('carId');
            $safetyMeansArray = $request->input('safetyMeansArray');

            $car = CarsForSales::where('id', $carId)->first();
            if (!$car){
                return response()->json(['state'=>'Car Error','message' => 'Car not found'], 404);
            }


            foreach ($safetyMeansArray as $safety){
                $existingSafety = CarForSaleSafetyModel::where('car_sale_id', $carId)->where('safety_id', $safety)->first();
                if ($existingSafety) {
                    $safetyName = SafetyMeansModel::where('id', $safety)->first()->name;
                    return response()->json(['message' => 'car already has this safety Mean :'.$safetyName], 422);
                }
                CarForSaleSafetyModel::create([
                    'car_sale_id' => $carId,
                    'safety_id' => $safety,
                ]);
            }
            return response()->json(['message' => 'Safety Means added successfully.']);

        } catch (\Exception $e) {
            // Handle the exception and redirect or return a response
            return response()->json(['message' => 'Server Error'.$e->getMessage()], 500);
        }
    }

    public function addCarSaleComfort(Request $request){
        $validator = Validator::make($request->all(), [
            'carId'=>'required|integer',
            'ComfortArray' => 'array',
            'ComfortArray.*' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()], 400);
        }
        try {
            $carId = $request->input('carId');
            $comfortArray = $request->input('ComfortArray');

            $car = CarsForSales::where('id', $carId)->first();
            if (!$car){
                return response()->json(['state'=>'Car Error','message' => 'Car not found'], 404);
            }


            foreach ($comfortArray as $comfort){
                $existingComfort = CarForSaleComfortModel::where('car_sale_id', $carId)->where('comfort_id', $comfort)->first();
                if ($existingComfort) {
                    $comfortName = ComfortSpecificationsModel::where('id', $comfort)->first()->name;
                    return response()->json(['message' => 'car already has this comfort specification :'.$comfortName], 422);
                }
                CarForSaleComfortModel::create([
                    'car_sale_id' => $carId,
                    'comfort_id' => $comfort,
                ]);
            }
            return response()->json(['message' => 'Comfort Specifications added successfully.']);

        } catch (\Exception $e) {
            // Handle the exception and redirect or return a response
            return response()->json(['message' => 'Server Error'.$e->getMessage()], 500);
        }
    }

    public function addCarSaleTechnology(Request $request){
        $validator = Validator::make($request->all(), [
            'carId'=>'required|integer',
            'technologyArray' => 'array',
            'technologyArray.*' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()], 400);
        }
        try {
            $carId = $request->input('carId');
            $technologyArray = $request->input('technologyArray');

            $car = CarsForSales::where('id', $carId)->first();
            if (!$car){
                return response()->json(['state'=>'Car Error','message' => 'Car not found'], 404);
            }


            foreach ($technologyArray as $technology){
                $existingTechnology = CarForSaleTechnologyModel::where('car_sale_id', $carId)->where('technology_id', $technology)->first();
                if ($existingTechnology) {
                    $technologyName = TechnologyModel::where('id', $technology)->first()->name;
                    return response()->json(['message' => 'car already has this technology :'.$technologyName], 422);
                }
                CarForSaleTechnologyModel::create([
                    'car_sale_id' => $carId,
                    'technology_id' => $technology,
                ]);
            }
            return response()->json(['message' => 'Technologies added successfully.']);

        } catch (\Exception $e) {
            // Handle the exception and redirect or return a response
            return response()->json(['message' => 'Server Error'.$e->getMessage()], 500);
        }
    }

    public function addCarSaleExterior(Request $request){
        $validator = Validator::make($request->all(), [
            'carId'=>'required|integer',
            'exteriorArray' => 'array',
            'exteriorArray.*' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()], 400);
        }
        try {
            $carId = $request->input('carId');
            $exteriorArray = $request->input('exteriorArray');

            $car = CarsForSales::where('id', $carId)->first();
            if (!$car){
                return response()->json(['state'=>'Car Error','message' => 'Car not found'], 404);
            }


            foreach ($exteriorArray as $exterior){
                $existingExterior = CarForSaleExteriorEquipmentModel::where('car_sale_id', $carId)->where('exterior_equipment_id', $exterior)->first();
                if ($existingExterior) {
                    $exteriorName = ExteriorEquipmentModel::where('id', $exterior)->first()->name;
                    return response()->json(['message' => 'car already has this Exterior Equipment :'.$exteriorName], 422);
                }
                CarForSaleExteriorEquipmentModel::create([
                    'car_sale_id' => $carId,
                    'exterior_equipment_id' => $exterior,
                ]);
            }
            return response()->json(['message' => 'Exterior Equipments added successfully.']);

        } catch (\Exception $e) {
            // Handle the exception and redirect or return a response
            return response()->json(['message' => 'Server Error'.$e->getMessage()], 500);
        }
    }

}
