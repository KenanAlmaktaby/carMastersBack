<?php

namespace App\Http\Controllers\User\orders;

use App\Http\Controllers\Controller;
use App\Models\CarColors;
use App\Models\CarForSaleOrders;
use App\Models\CarsForSales;
use App\Models\CarStatus;
use App\Models\Status;
use App\Models\User;
use App\Notifications\UserOrderPending;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;


class CarOrdersController extends Controller
{
    public function bookCarForSale(Request $request){

        $validator = Validator::make($request->all(), [
            'user_id'=>'required|integer',
            'car_id' => 'required|integer',
            'color_id' => 'required|integer',
            'front_face_of_id_image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'back_face_of_id_image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'father_name' => 'required|string',
            'mother_name' => 'required|string',
            'place_of_birth' => 'required|string',
            'date_of_birth' => 'required|string',
            'national_number' => 'required|string',
            'registration' => 'required|string',
            'registration_number' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()], 400);
        }
        try {
            $user_id = $request->input('user_id');
            $car_id = $request->input('car_id');
            $color_id = $request->input('color_id');
            $car_color = CarColors::where('car_id', $car_id)->where('color_id', $color_id)->first();
            if(!$car_color){
                return  response()->json([
                    'status' => 'error',
                    'message' => 'Car not found'
                    ],404);
            }

            $car_color_id = $car_color->id;
            $existingBooking = CarForSaleOrders::where('car_color_id', $car_color_id)->where('user_id', $user_id)->first();
            if($existingBooking){
                return response()->json(['message' => 'the order already exist'], 409);
            }
            $car = CarsForSales::find($car_id);
            $deposit_int = (int) str_replace(',', '', $car->Deposit_Amount);
            $total_int = (int) str_replace(',', '', $car->Price);
            $remaining_price = $total_int - $deposit_int;
            $formatted_remaining = number_format($remaining_price, 2, '.', ',');
            if (!$request->file('front_face_of_id_image')) {
                return response()->json(['message' => 'Front image upload failed'], 422);
            }

            $uniqueName1 = uniqid('front_id_', true) . '.' . $request->file('front_face_of_id_image')->getClientOriginalExtension();
            $fileContent1 = file_get_contents($request->file('front_face_of_id_image')->getRealPath());
            $filePath1 = 'images/user_identifications/' . $uniqueName1;


            Storage::disk('public')->put($filePath1, $fileContent1);

            $imageUrl1 = asset('storage/' . $filePath1);

            if (!$request->file('back_face_of_id_image')) {
                return response()->json(['message' => 'Back image upload failed'], 422);
            }

            $uniqueName2 = uniqid('back_id_', true) . '.' . $request->file('back_face_of_id_image')->getClientOriginalExtension();
            $fileContent2 = file_get_contents($request->file('back_face_of_id_image')->getRealPath());
            $filePath2 = 'images/user_identifications/' . $uniqueName2;

            Storage::disk('public')->put($filePath2, $fileContent2);

            $imageUrl2 = asset('storage/' . $filePath2);

            $car_order = new CarForSaleOrders();
            $car_order->user_id=$user_id;
            $car_order->car_color_id = $car_color_id;
            $car_order->front_face_of_id_image = $imageUrl1;
            $car_order->back_face_of_id_image = $imageUrl2;
            $car_order->father_name = $request->input('father_name');
            $car_order->mother_name = $request->input('mother_name');
            $car_order->place_of_birth = $request->input('place_of_birth');
            $car_order->date_of_birth = Carbon::createFromFormat('d/m/Y', $request->input('date_of_birth'));
            $car_order->national_number = $request->input('national_number');
            $car_order->registration = $request->input('registration');
            $car_order->registration_number = $request->input('registration_number');
            $car_order->deposit_amount = $car->Deposit_Amount;
            $car_order->total_price = $car->Price;
            $car_order->remaining_amount = $formatted_remaining;
            $car_order->save();

            $user = User::find($user_id);
            $pending_status = Status::where('name','Pending')->first();
            CarStatus::create([
                'car_sale_id'=>$car_id,
                'status_id'=>$pending_status->id
            ]);
            Notification::send($user , new UserOrderPending($pending_status->description));
            return  response()->json(['status'=>'success','message'=>'Car booking successfully','images'=>$car_order->front_face_of_id_image,'images2'=>$car_order->back_face_of_id_image],200);

        }catch (\Exception $e ){
            return  response()->json(['status'=>'Failed','message'=>'Server Error'.$e->getMessage()],500);
        }
    }

}
