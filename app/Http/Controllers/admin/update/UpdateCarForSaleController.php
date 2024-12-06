<?php

namespace App\Http\Controllers\admin\update;

use App\Http\Controllers\Controller;
use App\Models\CarColors;
use App\Models\CarsForSales;
use App\Models\Colors;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class UpdateCarForSaleController extends Controller
{
//    public function __construct()
//    {
//        $this->middleware('auth:sanctum');
//    }
    public function updateCarQuantity(Request $request,int $car_id)
    {
        $validator = Validator::make($request->all(), [
            'color_id' => 'required|integer',
            'quantity' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()], 400);
        }

        $color_id = $request->input('color_id');
        $new_quantity = $request->input('quantity');
        $success = [];
        try {
            $car = DB::table('car_colors')
                ->where('car_id', $car_id)
                ->where('deleted_at',null)
                ->first();

            if (!$car) {
                return response()->json(['message' => 'car not found '], 404);
            }


            $exist_color = DB::table('car_colors')
                ->where('car_id', $car_id)
                ->where('deleted_at',null)
                ->where('color_id', $color_id)->first();

            if ($exist_color) {
                if ($new_quantity == 0) {
                    $existing_car_color = CarColors::where('car_id', $car_id)->where('color_id', $color_id)->first();
                    $existing_car_color->delete();
                } else {
                    DB::table('car_colors')
                        ->where('car_id', $car_id)
                        ->where('color_id', $color_id)
                        ->update(['quantity' => $new_quantity]);
                }

                $totalQuantity = DB::table('car_colors')
                    ->where('car_id', $car_id)
                    ->where('deleted_at',null)
                    ->sum('quantity');

                DB::table('cars_for_sales')
                    ->where('id', $car_id)
                    ->update(['Number_Of_Cars' => $totalQuantity]);

                if ($totalQuantity == 0) {
                    $car = CarsForSales::where('id', $car_id);
                    $car->delete();
                }

                $success = [
                    'carId' => $car_id,
                    'number_of_cars' => $totalQuantity,
                    'newQuantity' => $new_quantity
                ];
                return response()->json(['message' => 'Quantity updated successfully', 'success' => $success]);
            }else{
                return response()->json(['message' => 'Failed to update car quantity'], 422);
            }
        }catch (\Exception $e) {
            return response()->json(['message' => 'Server Error', 'error' => $e->getMessage()], 500);
        }

    }

    public function updateCarSaleColor(Request $request,$car_id){

        $validator = Validator::make($request->all(), [
            'color_id_old' => 'required|integer',
            'color_id_new' => 'required|integer'
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()], 400);
        }

        $color_id_old = $request->input('color_id_old');
        $color_id_new = $request->input('color_id_new');
        try {
            $car = DB::table('car_colors')
                ->where('car_id', $car_id)
                ->where('deleted_at',null)
                ->first();

            if (!$car) {
                return response()->json(['message' => 'car not found '], 404);
            }


            $exist_color = DB::table('car_colors')
                ->where('car_id', $car_id)
                ->where('deleted_at',null)
                ->where('color_id', $color_id_old)->first();

            if ($exist_color) {

                DB::table('car_colors')
                    ->where('car_id', $car_id)
                    ->where('deleted_at', null)
                    ->where('color_id', $color_id_old)
                    ->update(['color_id' => $color_id_new]);

                $success = [
                    'carId' => $car_id,
                    'color_old' => $color_id_old,
                    'color_new' => $color_id_new
                ];
                return response()->json(['message' => 'Color updated successfully', 'success' => $success]);
            }else{
                return response()->json(['message' => 'Failed to update car color'], 422);
            }
        }catch (\Exception $e) {
            return response()->json(['message' => 'Server Error', 'error' => $e->getMessage()], 500);
        }
    }

    public function updateCarForSale(Request $request, $id)
    {
        // Step 1: Find the car by ID
        $car = CarsForSales::find($id);

        // Check if the car exists
        if (!$car) {
            return response()->json(['message' => 'Car not found'], 404);
        }

        // Step 2: Validate the incoming request data
        $validator = Validator::make($request->all(), [
            'Car_Brand_Id' => 'sometimes|required|integer',
            'Model' => 'sometimes|required|string',
            'Type' => 'sometimes|required|string',
            'Car_Class' => 'sometimes|required|string',
            'Car_Transmission' => 'sometimes|required|string',
            'Propulsion_Type' => 'sometimes|required|string',
            'Engine_Type' => 'sometimes|required|string',
            'Engine_Size' => 'sometimes|required|string',
            'Fuel_Tank_Capacity' => 'sometimes|required|string',
            'Fuel_Type' => 'sometimes|required|string',
            'Fuel_Economy' => 'sometimes|required|string',
            'Number_Of_Seats' => 'sometimes|required|string',
            'Agency_Warranty' => 'sometimes|required|string',
            'Price' => 'sometimes|required|string',
        ]);


        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        try {
            // Step 3: Check if the price has changed
            $priceChanged = false;
            if ($request->has('Price') && $request->input('Price') != $car->Price) {
                $priceChanged = true;
            }

            // Step 4: Update only the attributes that are present in the request
            $car->fill($request->only([
                'Car_Brand_Id',
                'Model',
                'Type',
                'Car_Class',
                'Car_Transmission',
                'Propulsion_Type',
                'Engine_Type',
                'Engine_Size',
                'Fuel_Tank_Capacity',
                'Fuel_Type',
                'Fuel_Economy',
                'Number_Of_Seats',
                'Agency_Warranty',
            ]));


            if ($priceChanged) {
                $newPrice = str_replace(',', '', $request->input('Price')); // Remove commas
                $deposit_calculate = (float)$newPrice * 0.2;
                $formatted_deposit = number_format($deposit_calculate, 2, '.', ',');
                $car->Price = $request->input('Price');
                $car->Deposit_Amount = $formatted_deposit;
            }
            // Debugging: Log the car before saving
            $car->save();


            return response()->json(['message' => 'Car updated successfully', 'car' =>  $car], 200);
        }catch (\Exception $e){
            return response()->json(['message' =>'Server Error'.$e->getMessage()],500);
        }
    }
}
