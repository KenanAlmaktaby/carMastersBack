<?php

namespace App\Http\Controllers;

use App\Models\CarForSaleExteriorEquipmentModel;
use App\Models\CarsForSales;
use App\Models\ExteriorEquipmentModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ExteriorController extends BaseController
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function addCarExterior(Request $request){
        $validator = Validator::make($request->all(), [
            'carId'=>'required|integer',
            'exteriorArray' => 'array',
            'exteriorArray.*' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        try {
            $carId = $request->input('carId');
            $exteriorArray = $request->input('exteriorArray');

            $car = CarsForSales::where('id', $carId)->first();
            if (!$car){
                return $this->sendNotFound('Car not found');
            }

            $data = [];
            foreach ($exteriorArray as $exterior){
                $existingExterior = CarForSaleExteriorEquipmentModel::where('car_sale_id', $carId)->where('exterior_equipment_id', $exterior)->first();
                if ($existingExterior) {
                    $exteriorName = ExteriorEquipmentModel::where('id', $exterior)->first()->name;
                    return $this->sendValidationError('car already has this Exterior Equipment :'.$exteriorName,null);
                }
                CarForSaleExteriorEquipmentModel::create([
                    'car_sale_id' => $carId,
                    'exterior_equipment_id' => $exterior,
                ]);

                $data [] = [
                    'car_id' => $carId,
                    'exterior_equipment_id' => $exterior,
                ];
            }
            return $this->sendResponse($data,'Exterior Equipments added successfully.');

        } catch (\Exception $e) {
            return $this->sendServerError('Server Error'.$e->getMessage());
        }
    }

    public function getAllExteriorEquipments(){

        try{
            $exteriorEquipments = ExteriorEquipmentModel::all();

            if($exteriorEquipments->isEmpty()){
                return $this->sendNoContent('No Exterior Equipments available!');
            }
            return $this->sendResponse($exteriorEquipments , 'success');
        }catch (\Exception $e) {
            return $this->sendServerError('Failed! Server Error '.$e->getMessage());
        }
    }
}
