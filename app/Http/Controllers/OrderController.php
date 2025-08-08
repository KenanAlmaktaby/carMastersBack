<?php

namespace App\Http\Controllers;
use App\Models\Area;
use App\Models\OrderCarDetail;
use App\Models\Orders;
use App\Models\OrderItems;
use App\Models\Cart;
use App\Models\UserAddresses;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class OrderController extends BaseController
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function calculateCartTotal(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'delivery_method' => 'required|string|in:pickup,delivery',
            'address_id' => 'required_if:delivery_method,delivery|exists:user_addresses,id',
            'payment_method' => 'required|string|in:cash,stripe',
            'deposit_type' => 'required_if:payment_method,stripe|string|in:full,deposit',
        ]);

        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }

        try {
            $cart = Cart::with('items.item')->where('user_id', Auth::id())->first();

            if (!$cart || $cart->items->isEmpty()) {
                return $this->sendError('Cart is empty');
            }

            $subtotal = $cart->items->sum(function ($item) {
                if ($item->item_type === 'offer' && $item->item->offer_Status) {
                    return $item->quantity * $item->item->Discount;
                } else {
                    return $item->quantity * $item->item->price;
                }
            });

            $deliveryCost = 0;
            $shippingAddress = '';

            if ($request->delivery_method === 'delivery') {
                $address = UserAddresses::with('area')->find($request->address_id);
                $deliveryCost = $address->area->delivery_cost;
                $shippingAddress = $address->area->name . ', ' . $address->address_details;
            } else {
                $companyAddress = Area::where('name', 'like', '%أريج الخليج%')->first();
                $shippingAddress = $companyAddress->name;
            }

            $depositAmount = 0;
            $subWithDeposit = 0;
            if ($request->payment_method === 'stripe' && $request->deposit_type === 'deposit') {
                $carItems = $cart->items->filter(function ($item) {
                    return $item->item_type === 'car' ||
                        ($item->item_type === 'offer' && $item->item->offer_Status);
                });

                $anOtherItems = $cart->items->filter(function ($item) {
                    return $item->item_type !== 'car' && $item->item_type !== 'offer';
                });
                if($carItems){
                    $depositAmount = $carItems->sum(function ($item) {
                        return $item->quantity * $item->item->deposit_amount;
                    });
                }
                if ($anOtherItems){
                    $subWithDeposit =  $anOtherItems->sum(function ($item) {
                        return $item->quantity * $item->item->price;
                    });
                }

            }


            if ($request->payment_method === 'stripe' && $request->deposit_type === 'deposit') {
                $totalAmount = $depositAmount + $subWithDeposit + $deliveryCost;
                return $this->sendResponse([
                    'subtotal' => $depositAmount + $subWithDeposit,
                    'delivery_cost' => $deliveryCost,
                    'total_amount' => $totalAmount,
                    'shipping_address' => $shippingAddress,
                ], 'تم حساب إجمالي فاتورة السلة بنجاح');
            }

            $totalAmount = $subtotal + $deliveryCost;
            return $this->sendResponse([
                'subtotal' => $subtotal,
                'delivery_cost' => $deliveryCost,
                'total_amount' => $totalAmount,
                'shipping_address' => $shippingAddress,
            ], 'تم حساب إجمالي فاتورة السلة بنجاح');

        } catch (\Exception $e) {
            return $this->sendServerError('فشل في حساب إجمالي فاتورة السلة: ' . $e->getMessage());
        }
    }

    public function checkout(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'delivery_method' => 'required|string|in:pickup,delivery',
            'address_id' => 'required_if:delivery_method,delivery|exists:user_addresses,id',
            'payment_method' => 'required|string|in:cash,stripe',
            'deposit_type' => 'required_if:payment_method,stripe|string|in:full,deposit',
        ]);

        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }

        try {
            $cart = Cart::with('items.item')->where('user_id', Auth::id())->first();

            if (!$cart || $cart->items->isEmpty()) {
                return $this->sendError('Cart is empty');
            }

            $subtotal = $cart->items->sum(function ($item) {
                if ($item->item_type === 'offer' && $item->item->offer_Status) {
                    return $item->quantity * $item->item->Discount;
                } else {
                    return $item->quantity * $item->item->price;
                }
            });

            $deliveryCost = 0;
            $shippingAddress = '';

            if ($request->delivery_method === 'delivery') {
                $address = UserAddresses::with('area')->find($request->address_id);
                $deliveryCost = $address->area->delivery_cost;
                $shippingAddress = $address->area->name . ', ' . $address->address_details;
            } else {
                $companyAddress = Area::where('name', 'like', '%أريج الخليج%')->first();
                $shippingAddress = $companyAddress->name;
            }

            $depositAmount = 0;
            $subWithDeposit = 0;
            if ($request->payment_method === 'stripe' && $request->deposit_type === 'deposit') {
                $carItems = $cart->items->filter(function ($item) {
                    return $item->item_type === 'car' ||
                        ($item->item_type === 'offer' && $item->item->offer_Status);
                });

                $anOtherItems = $cart->items->filter(function ($item) {
                    return $item->item_type !== 'car' && $item->item_type !== 'offer';
                });
                if($carItems){
                    $depositAmount = $carItems->sum(function ($item) {
                        return $item->quantity * $item->item->deposit_amount;
                    });
                }
                if ($anOtherItems){
                    $subWithDeposit =  $anOtherItems->sum(function ($item) {
                        return $item->quantity * $item->item->price;
                    });
                }

            }


            if ($request->payment_method === 'stripe' && $request->deposit_type === 'deposit') {
                $totalAmount = $depositAmount + $subWithDeposit + $deliveryCost;
            } else{
                $totalAmount = $subtotal + $deliveryCost;
            }

            $order = Orders::create([
                'user_id' => Auth::id(),
                'status_id' => 1,
                'total_amount' => $totalAmount,
                'shipping_address' => $shippingAddress,
                'payment_method' => $request->payment_method,
                'payment_status' => $request->payment_method === 'stripe' ? 'pending' : 'cash_pending',
                'delivery_method' => $request->delivery_method,
                'address_details' => $shippingAddress,
                'delivery_cost' => $deliveryCost,
                'deposit_amount' => $depositAmount,
                'deposit_paid' => $request->payment_method === 'stripe' && $request->deposit_type === 'deposit',
            ]);

            // إضافة عناصر الطلب
            foreach ($cart->items as $cartItem) {
                $orderItem = OrderItems::create([
                    'order_id' => $order->id,
                    'item_id' => $cartItem->item_id,
                    'item_type' => $cartItem->item_type,
                    'quantity' => $cartItem->quantity,
                    'price' => $cartItem->item->price,
                ]);

                // إذا كانت سيارة، حفظ التفاصيل الإضافية
                if ($cartItem->item_type === 'App\Models\CarsForSales' && $cartItem->carDetails) {
                    OrderCarDetail::create([
                        'order_item_id' => $orderItem->id,
                        'birth_date' => $cartItem->carDetails->birth_date,
                        'place_of_birth' => $cartItem->carDetails->place_of_birth,
                        'national_id' => $cartItem->carDetails->national_id,
                        'id_front_face' => $cartItem->carDetails->id_front_face,
                        'id_back_face' => $cartItem->carDetails->id_back_face,
                        'driving_license' => $cartItem->carDetails->driving_license,
                    ]);
                }
            }

            $cart->items()->delete();

            // إنشاء الإشعارات
            $this->createNotifications($order);

            // إذا كان الدفع عبر stripe، نعيد رابط الدفع
            if ($request->payment_method === 'stripe') {
                $paymentData = [
                    'order_id' => $order->id,
                    'amount' => $totalAmount,
                    'description' => 'Payment for order #' . $order->id,
                    'deposit_type' => $request->deposit_type,
                ];

                return $this->sendResponse([
                    'order' => $order,
                    'payment_required' => true,
                    'payment_data' => $paymentData,
                ], 'Order created successfully. Payment required.');
            }

            return $this->sendCreated($order, 'Order placed successfully');
        } catch (\Exception $e) {
            return $this->sendServerError('Failed to place order: ' . $e->getMessage());
        }
    }

    public function getOrders()
    {
        try {
            $orders = Orders::with(['items.item', 'status'])
                ->where('user_id', Auth::id())
                ->get();

            return $this->sendResponse($orders, 'Orders retrieved successfully');
        } catch (\Exception $e) {
            return $this->sendServerError('Failed to retrieve orders: ' . $e->getMessage());
        }
    }

    public function getOrder($orderId)
    {
        try {
            $order = Orders::with(['items.item', 'status'])
                ->where('user_id', Auth::id())
                ->find($orderId);

            if (!$order) {
                return $this->sendNotFound('Order not found');
            }

            return $this->sendResponse($order, 'Order retrieved successfully');
        } catch (\Exception $e) {
            return $this->sendServerError('Failed to retrieve order: ' . $e->getMessage());
        }
    }

    protected function createNotifications(Orders $order)
    {
        // Notification for admin
        $order->notifications()->create([
            'type' => 'new_order',
            'data' => [
                'message' => 'New order #' . $order->id . ' has been placed',
                'order_id' => $order->id,
            ],
        ]);

        // Notification for user
        Auth::user()->notifications()->create([
            'type' => 'order_confirmation',
            'data' => [
                'message' => 'Your order #' . $order->id . ' has been received and is being processed',
                'order_id' => $order->id,
            ],
        ]);
    }
}
