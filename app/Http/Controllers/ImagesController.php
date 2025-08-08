<?php

namespace App\Http\Controllers;

use App\Models\Accessories;
use App\Models\AccessoriesImages;
use App\Models\CarForSaleImagesModel;
use App\Models\CarsForSales;
use App\Models\SparePartImages;
use App\Models\SpareParts;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ImagesController extends BaseController
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function addCarImages(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'carId'=>'required|integer',
            'Images' => 'array',
            'Images.*' => 'required|array',
            'Images.*.*' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }

        try {
            $carId = $request->input('carId');
            $images = $request->input('Images');
            $imageFiles = [];
            $i = 1;

            $car = CarsForSales::where('id', $carId)->first();
            if (!$car) {
                return $this->sendNotFound('Car not found');
            }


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


            foreach ($imageFiles as $imageFile) {
                $fileIndex = $imageFile['index'];
                $fileName = $imageFile['name'];
                $fileContent = $imageFile['image'];

                $filePath = '/images/carsForSales/' . $fileName;
                Storage::disk('public')->put($filePath, $fileContent);

                $imageUrl = asset('storage' . $filePath);


                $URL_Images[] = $imageUrl;
                CarForSaleImagesModel::create([
                    'car_id' => $carId,
                    'url' => $imageUrl,
                ]);
            }

            $data[] = [
                'car_id' => $carId,
                'images' => $URL_Images,
            ];

            return $this->sendResponse($data,"Images added successfully");
        }catch (\Exception $e) {

            return $this->sendServerError('Server Error '.$e->getMessage());
        }
    }

    public function addAccessoryImages(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'accessoryId' => 'required|integer',
            'images' => 'array',
            'images.*' => 'required|array',
            'images.*.*' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }

        try {
            $accessoryId = $request->input('accessoryId');
            $images = $request->input('images');
            $imageFiles = [];
            $i = 1;

            $accessory = Accessories::where('id', $accessoryId)->first();
            if (!$accessory) {
                return $this->sendNotFound('Accessory not found');
            }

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

            foreach ($imageFiles as $imageFile) {
                $fileIndex = $imageFile['index'];
                $fileName = $imageFile['name'];
                $fileContent = $imageFile['image'];

                $filePath = '/images/accessories/' . $fileName;
                Storage::disk('public')->put($filePath, $fileContent);

                $imageUrl = asset('storage' . $filePath);

                $URL_Images[] = $imageUrl;
                AccessoriesImages::create([
                    'accessory_id' => $accessoryId,
                    'url' => $imageUrl,
                ]);
            }
            $data[] = [
                'accessory_id' => $accessoryId,
                'images' => $URL_Images,
            ];

            return $this->sendResponse($data,"Images added successfully");
        }catch (\Exception $e){
            return $this->sendServerError('Server Error '.$e->getMessage());
        }
    }

    public function addSparePartImages(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'spare_part_id' => 'required|integer',
            'images' => 'array',
            'images.*' => 'required|array',
            'images.*.*' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }

        try {
            $spare_part_id = $request->input('spare_part_id');
            $images = $request->input('images');
            $imageFiles = [];
            $i = 1;

            $spare_part = SpareParts::where('id', $spare_part_id)->first();
            if (!$spare_part) {
                return $this->sendNotFound('Spare part not found');
            }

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

            foreach ($imageFiles as $imageFile) {
                $fileIndex = $imageFile['index'];
                $fileName = $imageFile['name'];
                $fileContent = $imageFile['image'];

                $filePath = '/images/spare_parts/' . $fileName;
                Storage::disk('public')->put($filePath, $fileContent);

                $imageUrl = asset('storage' . $filePath);

                $URL_Images[] = $imageUrl;
                SparePartImages::create([
                    'spare_part_id' => $spare_part_id,
                    'url' => $imageUrl,
                ]);
            }
            $data[] = [
                'spare_part_id' => $spare_part_id,
                'images' => $URL_Images,
            ];

            return $this->sendResponse($data,"Images added successfully");
        }catch (\Exception $e){
            return $this->sendServerError('Server Error '.$e->getMessage());
        }
    }
}
