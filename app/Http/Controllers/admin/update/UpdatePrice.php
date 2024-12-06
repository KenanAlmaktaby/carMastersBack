<?php

namespace App\Http\Controllers\admin\update;

use App\Http\Controllers\Controller;
use App\Models\Accessories;
use App\Models\carsforrent;
use App\Models\CarsForSales;
use App\Models\SpareParts;
use Illuminate\Http\Request;


class UpdatePrice extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }
    public function UpdateSparePartsPrice(Request $request, $id)
    {
       
        $sparePart = SpareParts::findOrFail($id);
    
        
        $validatedData = $request->validate([
            'price' => 'required|integer',
        ]);
    
        // Check if the new price is different from the old price
        if ($validatedData['price'] === $sparePart->price) {
            return response()->json(['message' => 'Price is already set to ' . $sparePart->price]);
        }
    
        // Update the price of the spare part
        $sparePart->price = $validatedData['price'];
        $sparePart->save();
    
        // Return a response indicating the success of the update
        return response()->json(['message' => 'Price updated successfully']);
    }


    public function UpdateCarForRentPrice(Request $request, $id)
    {
       
        $carforrent = carsforrent::findOrFail($id);
    
        
        $validatedData = $request->validate([
            'price' => 'required|integer',
        ]);
                
             // Check if the new price is different from the old price
        if ($validatedData['price'] === $carforrent->Price) {
            return response()->json(['message' => 'Price is already set to ' . $carforrent->Price]);
        }
    
        // Update the price of the spare part
        $carforrent->Price = $validatedData['price'];
        $carforrent->save();
    
        // Return a response indicating the success of the update
        return response()->json(['message' => 'Price updated successfully']);
    }



    public function UpdateCarForSalePrice(Request $request, $id)
    {
        $carforsale = CarsForSales::findOrFail($id);
        
        $validatedData = $request->validate([
            'price' => 'required|integer',
        ]);
        
        // Check if there is a discount on the car
        if ($carforsale->Discount > 0) {
            return response()->json(['message' => 'This car has a discount offer']);
        }
           // Check if the new price is different from the old price
           if ($validatedData['price'] === $carforsale->Price) {
            return response()->json(['message' => 'Price is already set to ' . $carforsale->Price]);
        }
        
        // Update the price of the car
        $carforsale->Price = $validatedData['price'];
        $carforsale->save();
        
        // Return a response indicating the success of the update
        return response()->json(['message' => 'Price updated successfully']);
    }
    
    public function UpdateAccessoryPrice(Request $request, $id)
    {
       
        $accessory = Accessories::findOrFail($id);
    
        
        $validatedData = $request->validate([
            'price' => 'required|integer',
        ]);
    
        // Check if the new price is different from the old price
        if ($validatedData['price'] === $accessory->price) {
            return response()->json(['message' => 'Price is already set to ' . $accessory->price]);
        }
    
        // Update the price of the spare part
        $accessory->price = $validatedData['price'];
        $accessory->save();
    
        // Return a response indicating the success of the update
        return response()->json(['message' => 'Price updated successfully']);
    }

}