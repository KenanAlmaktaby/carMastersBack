<?php
namespace App\Http\Controllers;

use App\Models\book_car_for_rent;
use App\Models\carsforrent;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\payment;
use Illuminate\Support\Facades\Auth;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class OrderController extends Controller{

    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function orderCarForRent(Request $request)
    {
        try {
            $user = Auth::user();
            $carId = $request->input('car_id');
            $car = CarsForRent::findOrFail($carId);
            $start_date = Carbon::createFromFormat('d/m/Y', $request->input('start_date_rent'));
            $end_date = Carbon::createFromFormat('d/m/Y', $request->input('end_date_rent'));
            $price_after_modification = $request->input('Price_After_Modification');

            // Check if the car is already reserved in the same period
            $existingBooking = book_car_for_rent::where('car_id', $carId)
                ->where(function ($query) use ($start_date, $end_date) {
                    $query->where(function ($query) use ($start_date, $end_date) {
                        $query->where('start_date_rent', '>=', $start_date)
                            ->where('start_date_rent', '<=', $end_date);
                    })
                    ->orWhere(function ($query) use ($start_date, $end_date) {
                        $query->where('end_date_rent', '>=', $start_date)
                            ->where('end_date_rent', '<=', $end_date);
                    })
                    ->orWhere(function ($query) use ($start_date, $end_date) {
                        $query->where('start_date_rent', '<=', $start_date)
                            ->where('end_date_rent', '>=', $end_date);
                    });
                })
                ->first();

            if ($existingBooking) {
                // Car is already reserved in the same period
                return response()->json([
                    'message' => 'The car cannot be reserved because it is already reserved for this period.',
                    'existing_booking' => $existingBooking,
                ], 400);
            }
            $bookCar = new book_car_for_rent();
            $bookCar->user_id = $user->id;
            $bookCar->car_id = $car->id;
            $bookCar->start_date_rent = $start_date;
            $bookCar->end_date_rent = $end_date;
            $bookCar->price_after_modification = $price_after_modification;
            $bookCar->save();

            return response()->json([
                'message' => 'Car booked successfully! But you must pay to confirm the reservation.',
                'book_car_for_rent' => $bookCar,
                'car' => $car,
                'price_after_modification' => $price_after_modification,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to book car. Please try again.',
                'error' => $e->getMessage(),
            ], 404);
        }
    }

    public function addImagesForDriving_Certificate(Request $request, int $bookId)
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
                'index' => $i,
                'name' => $imageName,
                'image' => $imageData
            ];
            $i++;
        }

        $storedImages = [];
        $j = 1;
        foreach ($imageFiles as $imageFile) {
            $fileIndex = $imageFile['index'];
            $fileName = $imageFile['name'];
            $fileContent = $imageFile['image'];

            $filePath = '/images/' . $fileName;
            Storage::disk('public')->put($filePath, $fileContent);

            $imageUrl = asset('storage' . $filePath);

            $storedImages[] = [
                'index' => $fileIndex,
                'name' => $fileName,
                'image_url' => $imageUrl
            ];

            $URL_Images[] = $imageUrl ;
        }

        $drivingCertificate = json_encode($URL_Images);

        DB::table('book_car_for_rent')->where('id', $bookId)->update(['Driving_certificate' => $drivingCertificate]);

        return response()->json(['message' => 'Images stored successfully.', 'images' => $storedImages, 'url' => $URL_Images]);
    }

    public function addImagesForNational_identity(Request $request, int $bookId)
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
                'index' => $i,
                'name' => $imageName,
                'image' => $imageData
            ];
            $i++;
        }

        $storedImages = [];
        $j = 1;
        foreach ($imageFiles as $imageFile) {
            $fileIndex = $imageFile['index'];
            $fileName = $imageFile['name'];
            $fileContent = $imageFile['image'];

            $filePath = '/images/' . $fileName;
            Storage::disk('public')->put($filePath, $fileContent);

            $imageUrl = asset('storage' . $filePath);

            $storedImages[] = [
                'index' => $fileIndex,
                'name' => $fileName,
                'image_url' => $imageUrl
            ];

            $URL_Images[] = $imageUrl ;
        }

        $drivingCertificate = json_encode($URL_Images);

        DB::table('book_car_for_rent')->where('id', $bookId)->update(['National_identity' => $drivingCertificate]);

        return response()->json(['message' => 'Images stored successfully.', 'images' => $storedImages, 'url' => $URL_Images]);
    }

    /// getReservedDaysWithCarInfo
    public function getReservedDaysWithCarInfo($carId)
    {
        $bookings = book_car_for_rent::where('car_id', $carId)->get();

        if ($bookings->isEmpty()) {
            return response()->json(['message' => 'No bookings found for the provided car ID']);
        }

        $reservedDates = [];

        foreach ($bookings as $booking) {
            $startDate = Carbon::parse($booking->start_date_rent);
            $endDate = Carbon::parse($booking->end_date_rent);
            $reservedDays = $endDate->diffInDays($startDate) + 1; // Include the end date

            for ($i = 0; $i < $reservedDays; $i++) {
                $reservedDate = $startDate->copy()->addDays($i);
                $reservedDates[] = $reservedDate->format('d/m/Y');
            }
        }

        $car = CarsForRent::findOrFail($carId);

        return response()->json([
            'reserved_dates' => $reservedDates,
            'car_info' => $car
        ]);
    }


    public function getUserAllOrders()
    {
        $user = Auth::user();

        $reservations = book_car_for_rent::where('user_id', $user->id)->get();

        return $reservations;
    }
}
