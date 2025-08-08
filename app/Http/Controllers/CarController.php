<?php

namespace App\Http\Controllers;

use App\Models\CarForSaleImagesModel;
use App\Models\CarsForSales;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CarController extends BaseController
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function addCarForSale(Request $request)
    {


        $validator = Validator::make($request->all(), [
            'car_brand_id' => 'required|integer',
            'model' => 'required|string',
            'type' => 'required|string',
            'car_class' => 'required|string',
            'car_transmission' => 'required|string',
            'propulsion_type' => 'required|string',
            'engine_type' => 'required|string',
            'engine_size' => 'required|string',
            'fuel_tank_capacity' => 'required|string',
            'fuel_type' => 'required|string',
            'fuel_economy' => 'required|string',
            'color' => 'required|string',
            'number_of_seats' => 'required|string',
            'agency_warranty' => 'required|string',
            'number_of_cars' => 'required|string',
            'price' => 'required|string',
            'status' => 'required|boolean'
        ]);

        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }

        try {


            $existingCar = CarsForSales::where('car_brand_id', $request->input('car_brand_id'))
                ->where('model', $request->input('model'))
                ->where('type', $request->input('type'))
                ->where('car_class', $request->input('car_class'))
                ->where('color', $request->input('color'))
                ->where('price', $request->input('price'))
                ->first();


            if ($existingCar) {
                $errMessage = 'Car already exists.';
                return $this->sendValidationError($errMessage, null);
            }

            $price = str_replace(',', '', $request->input('price')); // Remove commas
            $deposit_calculate = (float)$price * 0.2;
            $formatted_deposit = number_format($deposit_calculate, 2, '.', ',');

            $car = new CarsForSales();
            $car->car_brand_id = $request->input('car_brand_id');
            $car->model = $request->input('model');
            $car->type = $request->input('type');
            $car->car_class = $request->input('car_class');
            $car->car_transmission = $request->input('car_transmission');
            $car->propulsion_type = $request->input('propulsion_type');
            $car->engine_type = $request->input('engine_type');
            $car->engine_size = $request->input('engine_size');
            $car->fuel_tank_capacity = $request->input('fuel_tank_capacity');
            $car->fuel_type = $request->input('fuel_type');
            $car->fuel_economy = $request->input('fuel_economy');
            $car->color = $request->input('color');
            $car->number_of_seats = $request->input('number_of_seats');
            $car->agency_warranty = $request->input('agency_warranty');
            $car->number_of_cars = $request->input('number_of_cars');
            $car->deposit_amount = $formatted_deposit;
            $car->price = $request->input('price');
            $car->status = $request->input('status');

            $car->save();

            return $this->sendCreated($car, 'Car added successfully');
        } catch (\Exception $e) {
            return $this->sendServerError('Server Error :Failed added car' . $e->getMessage());
        }
    }

    public function getAllCars(Request $request)
    {
        try {
            $query = CarsForSales::with(['carBrand', 'images']);

            if ($request->has('brand_name') && $request->brand_name) {
                $query->whereHas('carBrand', function ($q) use ($request) {
                    $q->where('brand', 'like', '%' . $request->brand_name . '%');
                });
            }

            if ($request->has('type') && $request->type) {
                $query->where('type', 'like', '%' . $request->type . '%');
            }

            if ($request->has('model') && $request->model) {
                $query->where('model', 'like', '%' . $request->model . '%');
            }

            if ($request->has('price') && $request->price) {
                $query->where('price', '<=', $request->price);
            }

            if ($request->has('status') && $request->status !== null) {
                $query->where('status', $request->status);
            }

            $cars = $query->get();

            if ($cars->isEmpty()) {
                return $this->sendNoContent();
            }

            $data = [];
            foreach ($cars as $car) {
                $car_id = $car->id;
                $brand = $car->carBrand;
                $brand_name = $brand ? $brand->brand : null;
                $type = $car->type;
                $model = $car->model;
                $car_class = $car->car_class;
                $price = $car->price;
                $status = $car->status;

                $image_urls = $car->images->pluck('url')->toArray();
                $first_image = !empty($image_urls) ? $image_urls[0] : null;

                $data[] = [
                    'car_id' => $car_id,
                    'brand_name' => $brand_name,
                    'type' => $type,
                    'model' => $model,
                    'car_class' => $car_class,
                    'price' => $price,
                    'status' => $status,
                    'image_url' => $first_image,
                ];
            }

            return $this->sendResponse($data, 'success');
        } catch (\Exception $e) {
            return $this->sendServerError('Failed! Server Error' . $e->getMessage());
        }
    }

    public function getCarForSaleById( $carId)
    {
        try {
            $car = CarsForSales::with(['carBrand', 'images', 'safetyMeans',
                'comfortSpecifications', 'Technology', 'exteriorEquipment'])->find($carId);
            if (!$car) {
                return $this->sendNotFound('Car Not Found!');
            }
            $carArray = $car->toArray();
            unset(
                $carArray['car_brand'],
                $carArray['images'],
                $carArray['safety_means'],
                $carArray['comfort_specifications'],
                $carArray['technology'],
                $carArray['exterior_equipment']
            );
            $brand = $car->carBrand;
            $brand_name = $brand ? $brand->brand : null;
            $image_urls = $car->images->pluck('url')->toArray();
            $safety = $car->safetyMeans->pluck('name')->toArray();
            $comfort= $car->comfortSpecifications->pluck('name')->toArray();
            $technology = $car->Technology->pluck('name')->toArray();
            $exterior = $car->exteriorEquipment->pluck('name')->toArray();

            $data = [
                'brand' => $brand_name,
                'car' => $carArray,
                'images' => $image_urls,
                'safety' => $safety,
                'comfort'=> $comfort,
                'technology' => $technology,
                'exterior' => $exterior
            ];
            return $this->sendResponse($data,'success');
        } catch (\Exception $e) {
            return $this->sendServerError('Failed server Error :'.$e->getMessage());
        }
    }
}
