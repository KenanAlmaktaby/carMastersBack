<?php

namespace App\Http\Controllers;

use App\Models\CarForSaleSafetyModel;
use App\Models\CarsForSales;
use App\Models\SafetyMeansModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SafetyMeansController extends BaseController
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function addCarSafetyMeans(Request $request){
        $validator = Validator::make($request->all(), [
            'carId'=>'required|integer',
            'safetyMeansArray' => 'array',
            'safetyMeansArray.*' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        try {
            $carId = $request->input('carId');
            $safetyMeansArray = $request->input('safetyMeansArray');

            $car = CarsForSales::where('id', $carId)->first();
            if (!$car){
                return $this->sendNotFound('Car not found!');
            }

            $data = [];
            foreach ($safetyMeansArray as $safety){
                $existingSafety = CarForSaleSafetyModel::where('car_sale_id', $carId)->where('safety_id', $safety)->first();
                if ($existingSafety) {
                    $safetyName = SafetyMeansModel::where('id', $safety)->first()->name;
                    return $this->sendValidationError('car already has this safety Mean :'.$safetyName,null);
                }
                CarForSaleSafetyModel::create([
                    'car_sale_id' => $carId,
                    'safety_id' => $safety,
                ]);

                $data [] =[
                    'car_id' => $carId,
                    'safety_id' => $safety,
                ];
            }
            return $this->sendResponse($data,'Safety Means added successfully.');

        } catch (\Exception $e) {
            return $this->sendServerError('Server Error'.$e->getMessage());
        }
    }

    public function getAllSafetyMeans(){

        try{
            $safetyMeans = SafetyMeansModel::all();

            if($safetyMeans->isEmpty()){
                return $this->sendNoContent('No safetyMeans available!');
            }

            return $this->sendResponse($safetyMeans , 'success');
        }catch (\Exception $e) {
            return $this->sendServerError('Failed! Server Error '.$e->getMessage());
        }

    }
}
