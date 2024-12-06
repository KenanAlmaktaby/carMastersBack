<?php

namespace App\Http\Controllers;


use Carbon\Carbon;
use App\Models\InternalMaintenance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class InternalMaintenanceController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function addInternalMaintenance(Request $request)
    {
        // Validate the request data
        $user = Auth::user();
        
        $validator = Validator::make($request->all(), [
            // 'user_id' => 'required|exists:users,id',
            'phone_number' => 'required',
            'type_of_car' => 'required|string',
            'date' => 'required|date',
            'periods' => 'required|in:Pm,Am',
        ]);
    
        // Check if validation fails
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        
        // Get the current time
        $currentTime = Carbon::now();
    
        // Check if the selected date is smaller than the current time
        if (Carbon::parse($request->input('date'))->isPast()) {
            return response()->json(['message' => 'Reservations cannot be made for past dates'], 422);
        }
    
        $existingReservation = InternalMaintenance::where('user_id', $user->id)
            ->where('phone_number', $request->input('phone_number'))
            ->where('type_of_car', $request->input('type_of_car'))
            ->where('date', Carbon::parse($request->input('date')))
            ->where('periods', $request->input('periods'))
            ->first();
    
        if ($existingReservation) {
            return response()->json(['message' => 'You have already pre-booked this order and it is in progress. Our team will contact you within a maximum of 20 minutes'], 200);
        }
    
        // Create a new InternalMaintenance instance
        $internalMaintenance = new InternalMaintenance();
        
        // Assign the validated data to the instance
        $internalMaintenance->user_id =  $user->id;
        $internalMaintenance->phone_number = $request->input('phone_number');
        $internalMaintenance->type_of_car = $request->input('type_of_car');
        $internalMaintenance->date = Carbon::parse($request->input('date'));
        $internalMaintenance->periods = $request->input('periods');
        
        // Save the internal maintenance record
        $internalMaintenance->save();
        
        // Return a success response
        return response()->json(['message' => 'Internal maintenance record added successfully']);
    }
    }