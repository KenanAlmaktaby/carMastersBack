<?php

namespace App\Http\Controllers\admin\orders;

use App\Http\Controllers\Controller;
use App\Models\CarForSaleOrders;
use App\Models\CarsForSales;

class GetOrdersController extends Controller
{
    public function getCarOrders(){
        try {
            // Eager load relationships to optimize queries
            $orders = CarForSaleOrders::with('order_statuses')->get();

            if ($orders->isEmpty()) {
                return response()->json(['message' => 'There are no orders added yet!'], 401);
            }
            $car = CarsForSales::find();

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
}
