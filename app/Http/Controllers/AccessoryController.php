<?php

namespace App\Http\Controllers;

use App\Models\Accessories;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AccessoryController extends BaseController
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function addAccessory(Request $request)
    {
        // Validate the request
        $validator = Validator::make($request->all(), [
            'name' => 'required|string',
            'brand' => 'required|string',
            'description' => 'required|string',
            'material' => 'string',
            'additional_information' => 'string',
            'quantity' => 'required|integer',
            'price' => 'required|integer',
            'status' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }

        try {

            $existingAccessory = Accessories::where('name', $request->input('name'))
                ->where('brand', $request->input('brand'))
                ->where('description', $request->input('description'))
                ->where('material', $request->input('material'))
                ->where('additional_information', $request->input('additional_information'))
                ->where('price', $request->input('price'))
                ->first();


            if ($existingAccessory) {
                $errMessage = 'Accessory already exists.';
                return $this->sendValidationError($errMessage, null);
            }

//            $featuresField = $request->input('Features');
//            $j=1;
//            $features_array = [];
//
//            foreach ($featuresField as $feature){
//                $features_array[] = [
//                    $j=>$feature,
//                ];
//                $j++;
//            }


            $Accessory = new Accessories();
            $Accessory->name = $request->input('name');
            $Accessory->brand = $request->input('brand');
            $Accessory->description = $request->input('description');
            $Accessory->material = $request->input('material');
//            $Accessory->Features = json_encode($features_array);
            $Accessory->additional_information = $request->input('additional_information');
            $Accessory->quantity = $request->input('quantity');
            $Accessory->price = $request->input('price');
            $Accessory->status = $request->input('status');

            $Accessory->save();
            return $this->sendResponse($Accessory , 'Accessory added successfully');
        } catch (\Exception $e) {
            return $this->sendServerError('Failed to add Accessory '.$e->getMessage());
        }
    }

    public function getAllAccessories(Request $request)
    {
        try {
            $query = Accessories::with(['images']);


            if ($request->has('name') && $request->name) {
                $query->where('name', 'like', '%' . $request->name . '%');
            }

            if ($request->has('brand') && $request->brand) {
                $query->where('brand', 'like', '%' . $request->brand . '%');
            }

            if ($request->has('price') && $request->price) {
                $query->where('price', '<=', $request->price);
            }

            if ($request->has('status') && $request->status !== null) {
                $query->where('status', $request->status);
            }

            $accessories = $query->get();

            if ($accessories->isEmpty()) {
                return $this->sendNoContent('No Accessories available');
            }

            $data = [];
            foreach ($accessories as $accessory) {
                $accessory_id = $accessory->id;
                $brand = $accessory->brand;
                $name = $accessory->name;
                $price = $accessory->price;
                $status = $accessory->status;

                $image_urls = $accessory->images->pluck('url')->toArray();
                $first_image = !empty($image_urls) ? $image_urls[0] : null;

                $data[] = [
                    'id' => $accessory_id,
                    'name' => $name,
                    'brand' => $brand,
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

    public function getAccessoryById( $accessoryId)
    {
        try {
            $accessory = Accessories::with(['images'])->find($accessoryId);
            if (!$accessory) {
                return $this->sendNotFound('Accessory Not Found!');
            }
            $accessoryArray = $accessory->toArray();
            unset(
                $accessoryArray['images'],
            );
            $image_urls = $accessory->images->pluck('url')->toArray();

            $data = [
                'accessory' => $accessoryArray,
                'images' => $image_urls,
            ];
            return $this->sendResponse($data,'success');
        } catch (\Exception $e) {
            return $this->sendServerError('Failed server Error :'.$e->getMessage());
        }
    }
}
