<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\UserAddresses;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AddressController extends BaseController
{

    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function addAddress(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'area_id' => 'required|exists:areas,id',
            'address_details' => 'required|string',
            'label' => 'nullable|string',
            'is_default' => 'sometimes|boolean',
        ]);

        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }

        $existingAddress = UserAddresses::where('user_id', Auth::id())
            ->where('area_id', $request->area_id)
            ->where('address_details', $request->address_details)
            ->first();

        if ($existingAddress) {
            return $this->sendError('هذا العنوان موجود بالفعل');
        }

        try {
            if ($request->is_default) {
                UserAddresses::where('user_id', Auth::id())->update(['is_default' => false]);
            }

            $address = UserAddresses::create([
                'user_id' => Auth::id(),
                'area_id' => $request->area_id,
                'address_details' => $request->address_details,
                'label' => $request->label,
                'is_default' => $request->is_default ?? false,
            ]);

            return $this->sendCreated($address, 'تم إضافة العنوان بنجاح');
        } catch (\Exception $e) {
            return $this->sendServerError('فشل في إضافة العنوان: ' . $e->getMessage());
        }
    }

    public function getMyAddresses()
    {
        try {

            $addresses = UserAddresses::with('area')
                ->where('user_id', Auth::id())
                ->get();

            if($addresses->isEmpty()){
                return $this->sendNoContent('لا يوجد عناوين متاحة !');
            }

            return $this->sendResponse($addresses, 'تم استرجاع العناوين بنجاح');
        } catch (\Exception $e) {
            return $this->sendServerError('فشل في استرجاع العناوين : ' . $e->getMessage());
        }
    }

    public function updateAddress(Request $request, $addressId)
    {
        $validator = Validator::make($request->all(), [
            'area_id' => 'sometimes|exists:areas,id',
            'address_details' => 'sometimes|string',
            'label' => 'nullable|string',
            'is_default' => 'sometimes|boolean',
        ]);

        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }

        try {
            $address = UserAddresses::where('user_id', Auth::id())
                ->find($addressId);

            if (!$address) {
                return $this->sendNotFound('العنوان غير موجود');
            }

            if ($request->is_default) {
                UserAddresses::where('user_id', Auth::id())
                    ->where('id', '!=', $addressId)
                    ->update(['is_default' => false]);
            }

            $address->update($request->all());

            return $this->sendResponse($address, 'تم تعديل العنوان بنجاح');
        } catch (\Exception $e) {
            return $this->sendServerError('فشل في تعديل العنوان : ' . $e->getMessage());
        }
    }

    public function deleteAddress($addressId)
    {
        try {
            $address = UserAddresses::where('user_id', Auth::id())
                ->find($addressId);

            if (!$address) {
                return $this->sendNotFound('العنوان غير موجود');
            }

            $address->delete();

            return $this->sendResponse([], 'تم حذف العنوان بنجاح ');
        } catch (\Exception $e) {
            return $this->sendServerError('فشل في حذف العنوان: ' . $e->getMessage());
        }
    }

}


