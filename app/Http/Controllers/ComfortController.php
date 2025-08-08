<?php

namespace App\Http\Controllers;

use App\Models\CarForSaleComfortModel;
use App\Models\CarsForSales;
use App\Models\ComfortSpecificationsModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ComfortController extends BaseController
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function addCarComfort(Request $request){
        $validator = Validator::make($request->all(), [
            'carId'=>'required|integer',
            'ComfortArray' => 'array',
            'ComfortArray.*' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        try {
            $carId = $request->input('carId');
            $comfortArray = $request->input('ComfortArray');

            $car = CarsForSales::where('id', $carId)->first();
            if (!$car){
                return $this->sendNotFound('Car not found',null);
            }

            $data=[];
            foreach ($comfortArray as $comfort){
                $existingComfort = CarForSaleComfortModel::where('car_sale_id', $carId)->where('comfort_id', $comfort)->first();
                if ($existingComfort) {
                    $comfortName = ComfortSpecificationsModel::where('id', $comfort)->first()->name;
                    return $this->sendValidationError('car already has this comfort specification :'.$comfortName,null);
                }
                CarForSaleComfortModel::create([
                    'car_sale_id' => $carId,
                    'comfort_id' => $comfort,
                ]);
                $data [] = [
                    'car_id' => $carId,
                    'comfort_id' => $comfort,
                ];
            }
            return $this->sendResponse($data,'Comfort Specifications added successfully.');

        } catch (\Exception $e) {
            return $this->sendServerError('Server Error'.$e->getMessage());
        }
    }

    public function getAllComfortSpecifications(){

        try{
            $comfortSpecifications = ComfortSpecificationsModel::all();

            if($comfortSpecifications->isEmpty()){
                return $this->sendNoContent('No comfort specifications available!');
            }

            return $this->sendResponse($comfortSpecifications,'success');
        }catch (\Exception $e) {
            return $this->sendServerError('Failed! Server Error '.$e->getMessage());
        }


    }
}
