<?php

namespace App\Http\Controllers\admin\update;

use App\Http\Controllers\Controller;
use App\Models\Colors;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UpdateAccessoryController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }
    public function updateColorAccessoryQuantity(Request $request,int $accessoryId)
    {
        $colorQuantityMap = [];
        $request->validate([
            'colorIds' => 'array|min:1',
            'colorIds.*' => 'required|integer',
            'quantities' => 'array|min:1',
            'quantities.*' => 'required|integer',
        ]);

        $colorIdsArray = $request->input('colorIds');
        $newQuantityArray = $request->input('quantities');

        try {
            $accessory = DB::table('accessories_colors')
                ->where('accessory_id', $accessoryId)
                ->first();

            if(!$accessory){
                return response()->json(['message'=>'accessory not found ',] , 404);
            }

            for ($i = 0; $i < count($colorIdsArray); $i++) {
                DB::table('accessories_colors')
                    ->where('accessory_id', $accessoryId)
                    ->where('color_id', $colorIdsArray[$i])
                    ->update(['quantity' => $newQuantityArray[$i]]);

                $updatedQuantity = $newQuantityArray[$i];

                $color = Colors::where('id' ,$colorIdsArray[$i])->first();

                if($updatedQuantity == 0){
                    DB::table('accessories_colors')
                        ->where('accessory_id', $accessoryId)
                        ->where('color_id', $colorIdsArray[$i])
                        ->delete();
                }else {
                    $colorQuantityMap [] = [
                    'colorId'=>$colorIdsArray[$i],
                    'colorName' => $color->name,
                    'quantity'=>$newQuantityArray[$i],
                    ];
                }
            }

            // Get the sum of all quantities for the given car_id
            $totalQuantity = DB::table('accessories_colors')
                ->where('accessory_id', $accessoryId)
                ->sum('quantity');

            if($totalQuantity == 0){
                DB::table('accessories')
                    ->where('id', $accessoryId)
                    ->delete();

            }else{
                DB::table('accessories')
                    ->where('id', $accessoryId)
                    ->update(['AllQuantity' => $totalQuantity]);
            }


            $success = [
                'accessoryId' => $accessoryId,
                'AllQuantity'=>$totalQuantity,
                'colorQuantityMap' => $colorQuantityMap
            ];

            return response()->json(['message' => 'Accessory quantity updated successfully', 'success' => $success]);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to update accessory quantity', 'error' => $e->getMessage()], 500);
        }
    }
}
