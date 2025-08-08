<?php

namespace App\Http\Controllers;

use App\Models\CarOrderDetail;
use App\Models\Cart;
use App\Models\CartItems;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Log;

class CartController extends BaseController
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function getCart()
    {
        try {
            $cart = Cart::firstOrCreate(['user_id' => Auth::id()]);

            // تحميل العناصر مع معالجة الأخطاء الفردية
            $cart->load(['items' => function($query) {
                $query->with(['item' => function($relation) {
                    try {
                        return $relation->get();
                    } catch (\Exception $e) {
                        \Illuminate\Support\Facades\Log::error('Failed to load cart item: ' . $e->getMessage());
                        return null;
                    }
                }]);
            }]);

            // تصفية العناصر التي فشل تحميلها
            $validItems = $cart->items->filter(function($item) {
                return !is_null($item->item);
            });

            if ($validItems->isEmpty()) {
                return $this->sendNoContent('السلة فارغة');
            }

            // تحديث العلاقة لتحتوي فقط على العناصر الصالحة
            $cart->setRelation('items', $validItems);

            return $this->sendResponse([
                'cart' => $cart,
//                'items' => $validItems->map(function($item) {
//                    return [
//                        'id' => $item->id,
//                        'item_id' => $item->item_id,
//                        'item_type' => $item->item_type,
//                        'quantity' => $item->quantity,
//                        'item_details' => $item->item
//                    ];
//                })
            ], 'تم استرجاع السلة بنجاح');
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Cart retrieval error: ' . $e->getMessage());
            return $this->sendServerError('فشل في استرجاع السلة: ' . $e->getMessage());
        }
    }

    public function addToCart(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'item_id' => 'required|integer',
            'item_type' => 'required|string|in:car,accessory,spare_part,offer',
            'quantity' => 'sometimes|integer|min:1',
            'birth_date' => 'required_if:item_type,car|required_if:item_type,offer',
            'place_of_birth' => 'required_if:item_type,car|required_if:item_type,offer',
            'national_id' => 'required_if:item_type,car|required_if:item_type,offer',
            'id_front_face' => 'required_if:item_type,car|required_if:item_type,offer|image|mimes:jpeg,png,jpg|max:2048',
            'id_back_face' => 'required_if:item_type,car|required_if:item_type,offer|image|mimes:jpeg,png,jpg|max:2048',
            'driving_license' => 'required_if:item_type,car|required_if:item_type,offer|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }

        try {
            $cart = Cart::firstOrCreate(['user_id' => Auth::id()]);

            $itemClass = $this->getItemModel($request->item_type);
            $item = $itemClass::find($request->item_id);

            if (!$item) {
                return $this->sendNotFound(ucfirst($request->item_type) . ' not found');
            }

            // التحقق من الكمية المتاحة
            $requestedQuantity = $request->quantity ?? 1;
            $availableField = $this->getAvailableQuantityField($request->item_type);

            if ($item->$availableField < $requestedQuantity) {
                return $this->sendError('الكمية المطلوبة غير متوفرة. الكمية المتاحة: ' . $item->$availableField);
            }

            if ($request->item_type === 'offer') {
                if (!$item->offer_Status) {
                    return $this->sendError('هذا العرض غير متوفر !!');
                }
            }

            $filePaths = [];
            if ($request->item_type === 'car' || $request->item_type === 'offer') {
                $filePaths = [
                    'id_front_face' => $request->file('id_front_face')->store('images/user_identifications', 'public'),
                    'id_back_face' => $request->file('id_back_face')->store('images/user_identifications', 'public'),
                    'driving_license' => $request->file('driving_license')->store('images/user_driving', 'public'),
                ];
            }

            $existingItem = $cart->items()
                ->where('item_id', $request->item_id)
                ->where('item_type', $request->item_type)
                ->first();

            if ($existingItem) {
                $newQuantity = $existingItem->quantity + $requestedQuantity;
                if ($item->$availableField < $newQuantity) {
                    return $this->sendError('الكمية الإجمالية تتجاوز الكمية المتاحة. الكمية المتاحة: ' . $item->$availableField);
                }

                $existingItem->update([
                    'quantity' => $newQuantity
                ]);

                if ($request->item_type === 'car' || $request->item_type === 'offer') {
                    $existingItem->carDetails()->updateOrCreate(
                        ['cart_item_id' => $existingItem->id],
                        [
                            'birth_date' => $request->birth_date,
                            'place_of_birth' => $request->place_of_birth,
                            'national_id' => $request->national_id,
                            'id_front_face' => $filePaths['id_front_face'],
                            'id_back_face' => $filePaths['id_back_face'],
                            'driving_license' => $filePaths['driving_license'],
                        ]
                    );
                }
            } else {
                $cartItem = CartItems::create([
                    'cart_id' => $cart->id,
                    'item_id' => $request->item_id,
                    'item_type' => $request->item_type,
                    'quantity' => $requestedQuantity
                ]);

                if ($request->item_type === 'car' || $request->item_type === 'offer') {
                    CarOrderDetail::create([
                        'cart_item_id' => $cartItem->id,
                        'birth_date' => $request->birth_date,
                        'place_of_birth' => $request->place_of_birth,
                        'national_id' => $request->national_id,
                        'id_front_face' => $filePaths['id_front_face'],
                        'id_back_face' => $filePaths['id_back_face'],
                        'driving_license' => $filePaths['driving_license'],
                    ]);
                }
            }

            return $this->sendResponse([], 'تم إضافة العنصر إلى السلة بنجاح');
        } catch (\Exception $e) {
            return $this->sendServerError('فشل في إضافة العنصر إلى السلة : ' . $e->getMessage());
        }
    }

    public function updateCartItem(Request $request, $itemId)
    {
        $validator = Validator::make($request->all(), [
            'quantity' => 'required|integer|min:1'
        ]);

        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }

        try {
            $cart = Cart::where('user_id', Auth::id())->first();
            if (!$cart) {
                return $this->sendNotFound('السلة غير موجودة!');
            }

            $item = $cart->items()->find($itemId);
            if (!$item) {
                return $this->sendNotFound('العنصر غير موجود في السلة!!');
            }

            $itemClass = $this->getItemModel($item->item_type);
            $product = $itemClass::find($item->item_id);

            if (!$product) {
                return $this->sendNotFound('المنتج غير موجود!');
            }

            $availableField = $this->getAvailableQuantityField($item->item_type);

            if ($product->$availableField < $request->quantity) {
                return $this->sendError('الكمية المطلوبة غير متوفرة. الكمية المتاحة: ' . $product->$availableField);
            }

            $item->update(['quantity' => $request->quantity]);

            return $this->sendResponse([], 'تم تحديث العنصر بنجاح');
        } catch (\Exception $e) {
            return $this->sendServerError('فشل في تحديث العنصر : ' . $e->getMessage());
        }
    }

    public function removeFromCart($itemId)
    {
        try {
            $cart = Cart::where('user_id', Auth::id())->first();
            if (!$cart) {
                return $this->sendNotFound('السلة غير موجودة!');
            }

            $item = $cart->items()->find($itemId);
            if (!$item) {
                return $this->sendNotFound('العنصر غير موجود في السلة!!');
            }

            $item->delete();

            return $this->sendResponse([], 'تم حذف العنصر من السلة بنجاح');
        } catch (\Exception $e) {
            return $this->sendServerError('فشل في حذف العنصر من السلة : ' . $e->getMessage());
        }
    }

    protected function getItemModel($type)
    {
        $models = [
            'car' => \App\Models\CarsForSales::class,
            'accessory' => \App\Models\Accessories::class,
            'spare_part' => \App\Models\SpareParts::class,
            'offer' => \App\Models\CarsForSales::class,
        ];

        if (!array_key_exists($type, $models)) {
            throw new \InvalidArgumentException("نوع العنصر غير صالح: {$type}");
        }

        return $models[$type];
    }

    protected function getAvailableQuantityField($type)
    {
        $fields = [
            'car' => 'number_of_cars',
            'accessory' => 'quantity',
            'spare_part' => 'quantity',
            'offer' => 'number_of_cars',
        ];

        if (!array_key_exists($type, $fields)) {
            throw new \InvalidArgumentException("نوع العنصر غير صالح: {$type}");
        }

        return $fields[$type];
    }
}
