<?php

namespace App\Http\Controllers\get;

use App\Http\Controllers\Controller;
use App\Models\Accessories;
use App\Models\CarBrandsModel;
use App\Models\CarColors;
use App\Models\carsforrent;
use App\Models\CarsForSales;
use App\Models\Colors;
use App\Models\ComfortSpecificationsModel;
use App\Models\ExteriorEquipmentModel;
use App\Models\SafetyMeansModel;
use App\Models\SpareParts;
use App\Models\TechnologyModel;


class GetAllDataController extends Controller
{
//    public function __construct()
//    {
//        $this->middleware('auth:sanctum');
//    }

    public function getAllCarsForSale()
    {
        try {
            // Eager load relationships to optimize queries
            $cars = CarsForSales::with('carBrand')->get();

            if ($cars->isEmpty()) {
                return response()->json(['message' => 'There are no cars added yet!'], 401);
            }

            $data = [];
            foreach ($cars as $car) {
                $car_id = $car->id;
                $brand = $car->carBrand; // Access the related brand directly
                $brand_name = $brand ? $brand->brand : null; // Get brand id or null
                $type = $car->Type;
                $model = $car->Model;
                $car_class = $car->Car_Class;
                $price = $car->Price;

                $car_color = CarColors::with('imagesSaleRelation')->where('car_id',$car_id)->get();

                if ($car_color->isEmpty()) {
                    return response()->json(['message' => 'No colors found for this car.'], 404);
                }
                $first_car_color = $car_color[0];

                $image_url = $first_car_color->imagesSaleRelation[0]->url;

//                // Access colors and quantities
//                $car_colors = $car->carForSaleColorsRelation;
//                $car_color_data = $car_colors->map(function($color) {
//                    return [
//                        'color_id' => $color->id,
//                        'quantity' => $color->pivot->quantity // Access the quantity from the pivot table
//                    ];
//                });

                $data[] = [
                    'car_id' => $car_id,
                    'brand_name' => $brand_name,
                    'type' => $type,
                    'model' => $model,
                    'car_class' => $car_class,
                    'price' => $price,
                    'image_url'=>$image_url,
                ];
            }

            return response()->json(['message' => 'Success', 'data' => $data]);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed! Server Error', 'error' => $e->getMessage()], 500);
        }
    }

    public function getAllAccessories()
    {
        try {
            $accessories = Accessories::all();

            if($accessories->isEmpty()){
                return response()->json(['message' => 'There is no Accessories added yet!'],401);
            }

            $data = [];
            foreach ($accessories as $accessory) {
                $accessory_id = $accessory->id;
                $name = $accessory->Name;
                $brand = $accessory->Brand;
                $price = $accessory->price;
                $decodedImages = json_decode($accessory->Images, true);

                $data[] = [
                    'accessory_id' => $accessory_id,
                    'name' => $name,
                    'brand' => $brand,
                    'price' => $price,
                    'images' => $decodedImages[0]
                ];

            }

            return response()->json(['message' => 'Success', 'data' => $data]);
        }catch (\Exception $e) {
            return response()->json(['message' => 'Failed! Server Error '],500);
        }
    }


    public function getAllSapreParts()
    {
        try {
            $spareparts = SpareParts::all();

            if($spareparts->isEmpty()){
                return response()->json(['message' => 'There is no SpareParts added yet!'],401);
            }

            $data = [];
            foreach ($spareparts as $sparepart) {
                $sparepart_id = $sparepart->id;
                $name = $sparepart->Name;
                $brand = $sparepart->Brand;
                $price = $sparepart->price;
                $decodedImages = json_decode($sparepart->Images, true);

                $data[] = [
                    'sparepart_id' => $sparepart_id,
                    'name' => $name,
                    'brand' => $brand,
                    'price' => $price,
                    'images' => $decodedImages[0]
                ];

            }

            return response()->json(['message' => 'Success', 'data' => $data]);
        }catch (\Exception $e) {
            return response()->json(['message' => 'Failed! Server Error '],500);
        }
    }
    //------ cars for rents --------------
    public function getAllCarsForRent()
    {
        try {
            $cars = carsforrent::all();

            if($cars->isEmpty()){
                return response()->json(['message' => 'There is no cars added yet!'],401);
            }



            $data = [];
            foreach ($cars as $car) {
                $car_id = $car->id;
                $name = $car->Name;
                $model = $car->Model;
                $production_year = $car->Production_Year;
                $price = $car->Price;
                $decodedImages = json_decode($car->Images, true);
                $first_image = $decodedImages[0];

                $data[] = [
                    'car_id' => $car_id,
                    'name' => $name,
                    'model' => $model,
                    'production_year' => $production_year,
                    'price' => $price,
                    'images' => $first_image,
                ];

            }

            return response()->json(['message' => 'Success', 'data' => $data]);
        }catch (\Exception $e) {
            return response()->json(['message' => 'Failed! Server Error '],500);
        }
    }

    public function getAllColors(){

        try{
        $colors = Colors::all();

        if($colors->isEmpty()){
            return response()->json(['message' => 'There is no colors added yet!'],401);
        }

        return response()->json(['message' => 'Success', 'colors' => $colors]);
        }catch (\Exception $e) {
        return response()->json(['message' => 'Failed! Server Error '],500);
        }


    }

    public function getAllBrands(){

        try{
            $brands = CarBrandsModel::all();

            if($brands->isEmpty()){
                return response()->json(['message' => 'There is no brands!'],401);
            }

            return response()->json(['message' => 'Success', 'brands' => $brands]);
        }catch (\Exception $e) {
            return response()->json(['message' => 'Failed! Server Error '],500);
        }


    }

    public function getAllSafetyMeans(){

        try{
            $safetyMeans = SafetyMeansModel::all();

            if($safetyMeans->isEmpty()){
                return response()->json(['message' => 'There is no safetyMeans!'],401);
            }

            return response()->json(['message' => 'Success', 'safetyMeans' => $safetyMeans]);
        }catch (\Exception $e) {
            return response()->json(['message' => 'Failed! Server Error '],500);
        }


    }

    public function getAllComfortSpecifications(){

        try{
            $comfortSpecifications = ComfortSpecificationsModel::all();

            if($comfortSpecifications->isEmpty()){
                return response()->json(['message' => 'There is no comfortSpecifications!'],401);
            }

            return response()->json(['message' => 'Success', 'comfortSpecifications' => $comfortSpecifications]);
        }catch (\Exception $e) {
            return response()->json(['message' => 'Failed! Server Error '],500);
        }


    }

    public function getAllTechnologies(){

        try{
            $technologies = TechnologyModel::all();

            if($technologies->isEmpty()){
                return response()->json(['message' => 'There is no technologies!'],401);
            }

            return response()->json(['message' => 'Success', 'technologies' => $technologies]);
        }catch (\Exception $e) {
            return response()->json(['message' => 'Failed! Server Error '],500);
        }


    }

    public function getAllExteriorEquipments(){

        try{
            $exteriorEquipments = ExteriorEquipmentModel::all();

            if($exteriorEquipments->isEmpty()){
                return response()->json(['message' => 'There is no exteriorEquipments!'],401);
            }

            return response()->json(['message' => 'Success', 'exteriorEquipments' => $exteriorEquipments]);
        }catch (\Exception $e) {
            return response()->json(['message' => 'Failed! Server Error '],500);
        }


    }
}

