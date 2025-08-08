<?php

namespace App\Http\Controllers;

use App\Models\SpareParts;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SparePartController extends BaseController
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function addSparePart(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string',
            'brand' => 'required|string',
            'description' => 'required|string',
            'additional_information' => 'string',
            'quantity' => 'required|integer',
            'price' => 'required|integer',
            'status' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }

        try {

            $existingSparePart = SpareParts::where('name', $request->input('name'))
                ->where('brand', $request->input('brand'))
                ->where('description', $request->input('description'))
                ->where('additional_information', $request->input('additional_information'))
                ->where('price', $request->input('price'))
                ->first();


            if ($existingSparePart) {
                $errMessage = 'Spare part already exists.';
                return $this->sendValidationError($errMessage, null);
            }



            $spare_part = new SpareParts();
            $spare_part->name = $request->input('name');
            $spare_part->brand = $request->input('brand');
            $spare_part->description = $request->input('description');
            $spare_part->additional_information = $request->input('additional_information');
            $spare_part->quantity = $request->input('quantity');
            $spare_part->price = $request->input('price');
            $spare_part->status = $request->input('status');

            $spare_part->save();
            return $this->sendResponse($spare_part , 'Spare part added successfully');
        } catch (\Exception $e) {
            return $this->sendServerError('Failed to add spare part : '.$e->getMessage());
        }
    }

    public function getAllSpareParts(Request $request)
    {
        try {
            $query = SpareParts::with(['images']);


            if ($request->has('name') && $request->name) {
                $query->where('name', 'like', '%' . $request->name . '%');
            }

            if ($request->has('brand') && $request->brand) {
                $query->where('brand', 'like', '%' . $request->brand . '%');
            }

            if ($request->has('price') && $request->price) {
                $query->where('price', '<=', $request->price);
            }

            if ($request->has('status') && $request->status !== null) {
                $query->where('status', $request->status);
            }

            $spare_parts = $query->get();

            if ($spare_parts->isEmpty()) {
                return $this->sendNoContent('No spare parts available');
            }

            $data = [];
            foreach ($spare_parts as $spare_part) {
                $spare_part_id = $spare_part->id;
                $brand = $spare_part->brand;
                $name = $spare_part->name;
                $price = $spare_part->price;
                $status = $spare_part->status;

                $image_urls = $spare_part->images->pluck('url')->toArray();
                $first_image = !empty($image_urls) ? $image_urls[0] : null;

                $data[] = [
                    'id' => $spare_part_id,
                    'name' => $name,
                    'brand' => $brand,
                    'price' => $price,
                    'status' => $status,
                    'image_url' => $first_image,
                ];
            }

            return $this->sendResponse($data, 'success');
        } catch (\Exception $e) {
            return $this->sendServerError('Failed! Server Error' . $e->getMessage());
        }
    }

    public function getSparePartById( $spare_part_id)
    {
        try {
            $spare_part = SpareParts::with(['images'])->find($spare_part_id);
            if (!$spare_part) {
                return $this->sendNotFound('Spare Part Not Found!');
            }
            $spare_parts_array = $spare_part->toArray();
            unset(
                $spare_parts_array['images'],
            );
            $image_urls = $spare_part->images->pluck('url')->toArray();

            $data = [
                'spare_part' => $spare_parts_array,
                'images' => $image_urls,
            ];
            return $this->sendResponse($data,'success');
        } catch (\Exception $e) {
            return $this->sendServerError('Failed server Error :'.$e->getMessage());
        }
    }
}
