<?php

namespace App\Http\Controllers\admin\add;


use App\Http\Controllers\Controller;
use App\Http\Controllers\get\GetColorsController;
use App\Models\Accessories;
use App\Models\AccessoriesColors;

use App\Models\Colors;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class AddAccessoriesController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    
    public function addAccessory(Request $request)
    {
        // Validate the request
        $validator = Validator::make($request->all(), [
            'Name' => 'required|string',
            'Brand' => 'required|string',
            'Description' => 'required|string',
            'Material' => 'string',
            'Features' => 'array',
            'Features.*' => 'string',
            'Additional_information' => 'string',
            'AllQuantity' => 'required|integer',
            'Price' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()], 400);
        }

        try {

            $existingAccessory = Accessories::where('Name', $request->input('Name'))
                ->where('Brand', $request->input('Brand'))
                ->where('Description', $request->input('Description'))
                ->where('Material', $request->input('Material'))
                ->where('Additional_information', $request->input('Additional_information'))
                ->where('Price', $request->input('Price'))
                ->first();


            if ($existingAccessory) {
                $existingColors = AccessoriesColors::where('accessory_id', $existingAccessory->id)->get();

                if($existingColors->isEmpty()){
                    return response()->json([
                        'colors'=>false,
                        'message' => 'Accessory already existing but doesn\'t have colors yet',
                        'AccessoryData'=>$existingAccessory,],
                        422);
                }
                $colorControllerObject = new GetColorsController();
                $response = $colorControllerObject->getAccessoryColorsByAccessoryId($existingAccessory->id);

                foreach ($existingColors as $accessoryColor){
                    $quantityArray[] = $accessoryColor['quantity'];
                }

                $colors = $response['colors'];

                foreach ($colors as $color){
                    $colorsArray[] = $color['name'];
                }

                for($i = 0 ; $i<count($quantityArray) ; $i++){
                    $success[] = [
                        'color'=>$colorsArray[$i],
                        'quantity'=>$quantityArray[$i]
                    ];
                }



                return response()->json([
                    'colors'=>true,
                    'message' => 'Accessory already exists, you can modify its information',
                    'AccessoryData'=>$existingAccessory,
                    'colorsQuantityMap'=> $success
                ], 422);
            }

            $featuresField = $request->input('Features');
            $j=1;
            $features_array = [];

            foreach ($featuresField as $feature){
                $features_array[] = [
                    $j=>$feature,
                ];
                $j++;
            }


            $Accessory = new Accessories();
            $Accessory->Name = $request->input('Name');
            $Accessory->Brand = $request->input('Brand');
            $Accessory->Description = $request->input('Description');
            $Accessory->Material = $request->input('Material');
            $Accessory->Features = json_encode($features_array);
            $Accessory->Additional_information = $request->input('Additional_information');
            $Accessory->AllQuantity = $request->input('AllQuantity');
            $Accessory->Price = $request->input('Price');
            $decoded_features = json_decode($Accessory->Features, true);

            $Accessory->save();
            // Redirect or return a response
            return response()->json(['message' => 'Accessory added successfully','data'=>$Accessory, 'features'=>$decoded_features], 200);
        } catch (\Exception $e) {
            // Handle the exception and redirect or return a response
            return response()->json(['message' => 'Failed to add the Accessory: '.$e->getMessage()], 500);
        }
    }

    public function addAccessoryColors(Request $request)
    {
        $colorIdArray = [];

        try {
            $request->validate([
                'accessoryId'=>'required|integer',
                'colors' => 'array',
                'colors.*' => 'required|string',
                'quantities'=>'array',
                'quantities.*' => 'required|integer',
            ]);

            $accessoryId = $request->input('accessoryId');
            $colorsArray = $request->input('colors');
            $quantityArray = $request->input('quantities');


            foreach ($colorsArray as $colorData ) {
                $colorName = $colorData;

                // Search for the color based on the colorName
                $color = Colors::where('name', $colorName)->first();

                if (!$color) {
                    return response()->json(['message' => 'Color not found: '.$colorName], 404);
                }

                $colorIdArray[] = $color->id;

            }

            $data = [];
            $message2 = '';

            if(count($colorIdArray)!= count($quantityArray)){
                return response()->json(['message' => 'Failed to add Accessory colors','error' => 'check fields and try again'], 400);
            }

            for($i = 0 ; $i<count($colorIdArray);$i++){
                $objectColorId = $colorIdArray[$i];
                $objectQuantity = $quantityArray[$i];

                $existingAccessoryColor = AccessoriesColors::where('accessory_id', $accessoryId)->where('color_id', $objectColorId)->first();

                $colorFound = Colors::where('id' ,$objectColorId)->first();
                if ($existingAccessoryColor) {
                    return response()->json(['message' => 'The Accessory already has the color with color_name: ' .$colorFound->name.$message2], 422);
                }

                $AccessoryColor = new AccessoriesColors();
                $AccessoryColor->accessory_id = $accessoryId;
                $AccessoryColor->color_id = $objectColorId;
                $AccessoryColor->quantity = $objectQuantity;
                $AccessoryColor->save();

                $totalQuantity = DB::table('accessories_colors')
                    ->where('accessory_id',$accessoryId )
                    ->sum('quantity');


                DB::table('accessories')
                    ->where('id', $accessoryId)
                    ->update(['AllQuantity' => $totalQuantity]);

                $data[] = [
                    'accessory_id' => $accessoryId,
                    'color_id' => $objectColorId,
                    'color_name' => $colorFound->name,
                    'quantity' => $objectQuantity,
                ];
                $message2 = ',but color '.$colorFound->name.' added successfully';
            }

            // Return a success response
            return response()->json(['message' => 'Accessory colors added successfully','data'=>$data , 'AllQuantity'=>$totalQuantity], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to add accessory colors '.$e->getMessage()], 500);
        }
    }

    public function addImagesForAccessory(Request $request, int $accessoryId)
    {
        $validator = Validator::make($request->all(), [
            'Images' => 'array',
            'Images.*' => 'required|array',
            'Images.*.*' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()], 400);
        }

        $images = $request->input('Images');
        $imageFiles = [];
        $i = 1;
        foreach ($images as $image) {
            $imageData = pack('C*', ...$image);
            $imageName = 'image_' . uniqid() . '.jpg';
            $imageFiles[] = [
                'index'=> $i,
                'name' => $imageName,
                'image' => $imageData
            ];
            $i++;
        }

        $storedImages = [];
        $j=1;
        foreach ($imageFiles as $imageFile) {
            $fileIndex = $imageFile['index'];
            $fileName = $imageFile['name'];
            $fileContent = $imageFile['image'];

            $filePath = '/images/' . $fileName;
            Storage::disk('public')->put($filePath, $fileContent);

            $imageUrl = asset('storage' . $filePath);

            $storedImages[]=[
                'index' =>$fileIndex,
                'name' => $fileName,
                'image_url' => $imageUrl
            ];

            $URL_Images[] = $imageUrl ;
        }
        DB::table('accessories')->where('id', $accessoryId)->update(['Images' => $URL_Images]);

        return response()->json(['message' => 'Images stored successfully.', 'images' => $storedImages , 'url '=>$URL_Images]);
    }

}