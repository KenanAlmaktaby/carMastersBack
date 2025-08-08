<?php

namespace App\Http\Controllers;

use App\Models\Area;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AreaController extends BaseController
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function getAreas(Request $request)
    {
        try {
            $query = Area::query();

            if ($request->has('name') && $request->name) {
                $query->where('name', 'like', '%' . $request->name . '%');
            }

            if ($request->has('status')  && $request->status !==null) {
                $query->where('status', $request->status);
            }

            if ($request->has('delivery_cost')  && $request->delivery_cost) {
                $query->where('delivery_cost','<=', $request->delivery_cost);
            }

            $areas = $query->get();

            if($areas->isEmpty()){
                return $this->sendNoContent('لا يوجد مناطق متاحة!');
            }

            return $this->sendResponse($areas,' تم استرجاع المناطق بنجاح');

        } catch (\Exception $e) {
            return $this->sendServerError('فشل في استرجاع المناطق:'.$e->getMessage());
        }
    }

    public function addArea(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:areas,name',
            'delivery_cost' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }

        try {
            $area = Area::create([
                'name' => $request->name,
                'delivery_cost' => $request->delivery_cost,
                'status' => true
            ]);

            return $this->sendCreated($area,'تم إضافة المنطقة بنجاح');

        } catch (\Exception $e) {
            return $this->sendServerError('فشل في إضافة المنطقة: '.$e->getMessage());
        }
    }

    public function updateArea(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255|unique:areas,name,' . $id,
            'delivery_cost' => 'sometimes|numeric|min:0',
            'status' => 'sometimes|boolean'
        ]);

        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }

        try {
            $area = Area::find($id);

            if(!$area){
                return $this->sendNotFound($id.'  لا يوجد منطقة بهذا المُعرّف  ');
            }

            $area->update([
                'name' => $request->name ?? $area->name,
                'delivery_cost' => $request->delivery_cost ?? $area->delivery_cost,
                'status' => $request->has('status') ? $request->status : $area->status
            ]);

            return $this->sendResponse($area,'تم تحديث المنطقة بنجاح');

        } catch (\Exception $e) {
            return $this->sendServerError('فشل في تحديث المنطقة: ' . $e->getMessage());
        }
    }
}
