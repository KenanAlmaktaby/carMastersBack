<?php

namespace App\Http\Controllers\admin\add;

use App\Http\Controllers\Controller;
use App\Models\SpareParts;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AddSparePartsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

public function AddSpareParts(Request $request){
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

            $existingSpareParts = SpareParts::where('Name', $request->input('Name'))
                ->where('Brand', $request->input('Brand'))
                ->where('Description', $request->input('Description'))
                ->where('Material', $request->input('Material'))
                ->where('Additional_information', $request->input('Additional_information'))
                ->where('Price', $request->input('Price'))
                ->first();


            $featuresField = $request->input('Features');
            $j=1;
            $features_array = [];

            foreach ($featuresField as $feature){
                $features_array[] = [
                    $j=>$feature,
                ];
                $j++;
            }


            $SparParts = new SpareParts();
            $SparParts->Name = $request->input('Name');
            $SparParts->Brand = $request->input('Brand');
            $SparParts->Description = $request->input('Description');
            $SparParts->Material = $request->input('Material');
            $SparParts->Features = json_encode($features_array);
            $SparParts->Additional_information = $request->input('Additional_information');
            $SparParts->AllQuantity = $request->input('AllQuantity');
            $SparParts->Price = $request->input('Price');
            $decoded_features = json_decode($SparParts->Features, true);

            $SparParts->save();

            // Redirect or return a response
            return response()->json(['message' => 'SparParts added successfully','data'=>$SparParts, 'features'=>$decoded_features], 200);
        } catch (\Exception $e) {
            // Handle the exception and redirect or return a response
            return response()->json(['message' => 'Failed to add the SparParts: '.$e->getMessage()], 500);
        }
}

public function addImagesForSpareParts(Request $request, int $accessoryId)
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
        DB::table('spare_parts')->where('id', $accessoryId)->update(['Images' => $URL_Images]);

        return response()->json(['message' => 'Images stored successfully.', 'images' => $storedImages , 'url '=>$URL_Images]);
    }

}