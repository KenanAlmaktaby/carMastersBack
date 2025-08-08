<?php

namespace App\Http\Controllers;

use App\Models\CarForSaleTechnologyModel;
use App\Models\CarsForSales;
use App\Models\TechnologyModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TechnologyController extends BaseController
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function addCarTechnology(Request $request){
        $validator = Validator::make($request->all(), [
            'carId'=>'required|integer',
            'technologyArray' => 'array',
            'technologyArray.*' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        try {
            $carId = $request->input('carId');
            $technologyArray = $request->input('technologyArray');

            $car = CarsForSales::where('id', $carId)->first();
            if (!$car){
                return $this->sendNotFound('Car not found');
            }

            $data = [];
            foreach ($technologyArray as $technology){
                $existingTechnology = CarForSaleTechnologyModel::where('car_sale_id', $carId)->where('technology_id', $technology)->first();
                if ($existingTechnology) {
                    $technologyName = TechnologyModel::where('id', $technology)->first()->name;
                    return $this->sendValidationError('car already has this technology :'.$technologyName,null);
                }
                CarForSaleTechnologyModel::create([
                    'car_sale_id' => $carId,
                    'technology_id' => $technology,
                ]);

                $data [] =[
                    'car_id' => $carId,
                    'technology_id' => $technology,
                ];
            }
            return $this->sendResponse($data,'Technologies added successfully.');

        } catch (\Exception $e) {
            return $this->sendServerError('Server Error'.$e->getMessage());
        }
    }

    public function getAllTechnologies(){
        try{
            $technologies = TechnologyModel::all();
            if($technologies->isEmpty()){
                return $this->sendNoContent('No technologies available!');
            }
            return $this->sendResponse($technologies , 'success');
        }catch (\Exception $e) {
            return $this->sendServerError('Failed! Server Error '.$e->getMessage());
        }
    }
}
