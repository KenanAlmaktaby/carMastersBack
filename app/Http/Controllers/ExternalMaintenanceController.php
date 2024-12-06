<?php

namespace App\Http\Controllers;

use App\Models\ExternalMaintenance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ExternalMaintenanceController extends Controller
{
    
        public function __construct()
        {
            $this->middleware('auth:sanctum');
        }
    
        public function addExternalMaintenanceOrder(Request $request)
        {
            
                // Validate the incoming request data
                $validator = Validator::make($request->all(), [
                    'phone_number' => 'required',
                    'type_of_car' => 'required',
                    'color_of_car' => 'required',
                    'plate_number' => 'required',
                    'model' => 'required',
                    'year_of_manufacture' => 'required',
                    'location' => 'required',
                ]);
            
                if ($validator->fails()) {
                    return response()->json(['message' => $validator->errors()], 400);
                }
            
                try {
                    $user = Auth::user();
            
                    // Check if the user has already pre-booked the same order
                    $existingOrder = ExternalMaintenance::where('user_id', $user->id)
                        ->where('phone_number', $request->input('phone_number'))
                        ->where('plate_number', $request->input('plate_number'))
                        ->where('location', $request->input('location'))
                        ->first();
            
                    if ($existingOrder) {
                        return response()->json(['message' => 'You have already pre-booked this order and it is in progress Our team will contact you within a maximum of 20 minutes'], 200);
                    }
            
                    $externalMaintenance = new ExternalMaintenance();
                    $externalMaintenance->phone_number = $request->input('phone_number');
                    $externalMaintenance->type_of_car = $request->input('type_of_car');
                    $externalMaintenance->color_of_car = $request->input('color_of_car');
                    $externalMaintenance->plate_number = $request->input('plate_number');
                    $externalMaintenance->model = $request->input('model');
                    $externalMaintenance->year_of_manufacture = $request->input('year_of_manufacture');
                    $externalMaintenance->location = $request->input('location');
                    $externalMaintenance->user_id = $user->id;
                    $externalMaintenance->save();
            
                    return response()->json([
                    'message' => 'External Maintenance order added successfully Our team will contact you within a maximum of 20 minutes',
                     'user' => $user,
                     'order' => $externalMaintenance
                    ], 200);
                } catch (\Exception $e) {
                    return response()->json(['message' => $e->getMessage()], 500);
                }
            }
        }