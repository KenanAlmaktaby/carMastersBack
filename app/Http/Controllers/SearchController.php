<?php
namespace App\Http\Controllers;

use App\Models\accessoriesforsale;
use App\Models\carsforrent;
use Illuminate\Http\Request;
use App\Models\carsforsale;
use App\Models\CarsForSales;

class SearchController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

//Search By Name And Model For Car For Sale
    public function searchcarforsaleByNameAndModel(Request $request)
    {
        $search = $request->get('search');
        $cars = CarsForSales::where('Name', 'LIKE', "%$search%")
        ->orWhere('Model', 'LIKE', "%$search%")
        ->get();
      
        if ($cars->count() > 0) {
            // Cars found, return all information
            $carList = [];
            foreach ($cars as $car) {
                $carList[] = [
                    'Image' => $car->Image,
                    'Name' => $car->Name,
                    'Model' => $car->Model,
                    'Price' => $car->Price,
                    'Production_Year' => $car->Production_Year,
                    'Car_Transmission' => $car->Car_Transmission,
                    'Propulsion_Type' => $car->Propulsion_Type,
                    'Engine_Type' => $car->Engine_Type,
                    'Engine_Size' => $car->Engine_Size,
                    'Fuel_Trank_Capacity' => $car->Fuel_Trank_Capacity,
                    'number_of_cars' => $car->number_of_cars,
                    
                ];
            }
            
            $response = [
                'message' => 'Cars found',
                'cars' => $carList
            ];
            return response()->json($response, 200);
        } else {
            // Cars not found
            $response = [
                'message' => 'Cars not found'
            ];
            return response()->json($response, 404);
        }
        
    }

  
//Search By Name And Model For Car For Sale
public function searchcarforrentByNameAndModel(Request $request)
{
    $search = $request->get('search');
    $cars = carsforrent::where('Name', 'LIKE', "%$search%")
    ->orWhere('Model', 'LIKE', "%$search%")
    ->get();
  
    if ($cars->count() > 0) {
        // Cars found, return all information
        $carList = [];
        foreach ($cars as $car) {
            $carList[] = [
                
                'Image' => $car->Image,
                'Name' => $car->Name,
                'Model' => $car->Model,
                'Color' => $car->Color,
                'Price' => $car->Price,
                'Production_Year' => $car->Production_Year,
                'Car_Transmission' => $car->Car_Transmission,
                'Propulsion_Type' => $car->Propulsion_Type,
                'Engine_Type' => $car->Engine_Type,
                'Engine_Size' => $car->Engine_Size,
                'Fuel_Trank_Capacity' => $car->Fuel_Trank_Capacity,
                'Number_For_Rented_Time' => $car->Number_For_Rented_Time,
                'Mileage' => $car->Mileage,

                
            ];
        }
        
        $response = [
            'message' => 'Cars found',
            'cars' => $carList
        ];
        return response()->json($response, 200);
    } else {
        // Cars not found
        $response = [
            'message' => 'Cars not found'
        ];
        return response()->json($response, 404);
    }
    
}


//Search By Name And Model For Car For Accessories
public function searchaccessoriesByNameAndModel(Request $request)
{
    $search = $request->get('search');
    $cars = accessoriesforsale::where('Name', 'LIKE', "%$search%")
    ->orWhere('Brand', 'LIKE', "%$search%")
    ->get();
  
    if ($cars->count() > 0) {
        // Cars found, return all information
        $carList = [];
        foreach ($cars as $car) {
            $carList[] = [
                
                'Image' => $car->Image,
                'Name' => $car->Name,
                'Brand' => $car->Brand,
                'Description' => $car->Description,
                'Materrial' => $car->Materrial,
                'Colors' => $car->Colors,
                'price' => $car->price,
                'Features' => $car->Features,
                'Additional_information' => $car->Additional_information,
                
            ];
        }
        
        $response = [
            'message' => 'Accessories found',
            'cars' => $carList
        ];
        return response()->json($response, 200);
    } else {
        // Cars not found
        $response = [
            'message' => 'Accessories not found'
        ];
        return response()->json($response, 404);
    }
    
}
    
}