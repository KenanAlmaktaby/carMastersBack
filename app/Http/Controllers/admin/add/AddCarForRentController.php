<?php

namespace App\Http\Controllers\admin\add;

use App\Http\Controllers\Controller;
use App\Models\carsforrent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class AddCarForRentController extends Controller
{
//    public function __construct()
//    {
//        $this->middleware('auth:sanctum');
//    }

    public function addCarForRent(Request $request)
    {
        // Validate the input data
        $validatedData = $request->validate([
            'Name' => 'required|string',
            'Model' => 'required|string',
            'Color' => 'required|string',
            'Price' => 'required|integer',
            'Production_Year' => 'required|integer',
            'Car_Transmission' => 'required|string',
            'Propulsion_Type' => 'required|string',
            'Engine_Type' => 'required|string',
            'Engine_Size' => 'required|string',
            'Fuel_Tank_Capacity' => 'required|string',
            'Number_For_Rented_Time' => 'required|integer',
            'Mileage' => 'required|string',
            'registration_plate' => 'required|string',
            'price_type' => 'required|string|in:daily,monthly',
        ]);


        $existingCar = carsforrent::where('Name', $request->input('Name'))
            ->where('Model', $request->input('Model'))
            ->where('Price', $request->input('Price'))
            ->where('Production_Year', $request->input('Production_Year'))
            ->where('Car_Transmission', $request->input('Car_Transmission'))
            ->where('Propulsion_Type', $request->input('Propulsion_Type'))
            ->where('Engine_Type', $request->input('Engine_Type'))
            ->where('Engine_Size', $request->input('Engine_Size'))
            ->where('Fuel_Tank_Capacity', $request->input('Fuel_Tank_Capacity'))
            ->where('Number_For_Rented_Time', $request->input('Number_For_Rented_Time'))
            ->where('Mileage', $request->input('Mileage'))
            ->first();


        if ($existingCar) {

            return response()->json([
                'message' => 'Car already exists, you can modify its information',
                'carData'=>$existingCar,
            ], 422);
        }

        // Create a new CarForRent instance
        try {
            $carForRent = new carsforrent();
            $carForRent->Name = $validatedData['Name'];
            $carForRent->Model = $validatedData['Model'];
            $carForRent->Color = $validatedData['Color'];
            $carForRent->Price = $validatedData['Price'];
            $carForRent->Production_Year = $validatedData['Production_Year'];
            $carForRent->Car_Transmission = $validatedData['Car_Transmission'];
            $carForRent->Propulsion_Type = $validatedData['Propulsion_Type'];
            $carForRent->Engine_Type = $validatedData['Engine_Type'];
            $carForRent->Engine_Size = $validatedData['Engine_Size'];
            $carForRent->Fuel_Tank_Capacity = $validatedData['Fuel_Tank_Capacity'];
            $carForRent->Number_For_Rented_Time = $validatedData['Number_For_Rented_Time'];
            $carForRent->Mileage = $validatedData['Mileage'];
            $carForRent->registration_plate = $validatedData['registration_plate'];
            $carForRent->price_type = $validatedData['price_type'];

            // Save the car for rent in the database
            $carForRent->save();

            // Redirect or return a response
            return response()->json(['message' => 'Car added successfully','data'=>$carForRent], 200);
        } catch (\Exception $e) {
            // Handle the exception and redirect or return a response
            return response()->json(['message' => 'Failed to add the car: ' . $e->getMessage()], 404);
        }
    }

    public function addImagesForRent(Request $request, int $carId)
    {
        $validator = Validator::make($request->all(), [
            'Images' => 'array',
            'Images.*' => 'required|array',
            'Images.*.*' => 'required|integer',
        ]);if ($validator->fails()) {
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
        DB::table('carsforrents')->where('id', $carId)->update(['Images' => $URL_Images]);

        return response()->json(['message' => 'Images stored successfully.', 'images' => $storedImages , 'url '=>$URL_Images]);
    }
}
