<?php

namespace App\Http\Controllers;

use App\Models\Orders;
use App\Models\Status;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AdminOrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
        $this->middleware('admin');
    }

    public function getAllOrders()
    {
        try {
            $orders = Orders::with(['user', 'items.item', 'status','items.carDetails'])->get();
            return $this->sendResponse($orders, 'All orders retrieved successfully');
        } catch (\Exception $e) {
            return $this->sendServerError('Failed to retrieve orders: ' . $e->getMessage());
        }
    }

    public function updateOrderStatus(Request $request, $orderId)
    {
        $validator = Validator::make($request->all(), [
            'status_id' => 'required|integer|exists:statuses,id',
        ]);

        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }

        try {
            $order = Orders::find($orderId);
            if (!$order) {
                return $this->sendNotFound('Order not found');
            }

            $oldStatus = $order->status;
            $order->update(['status_id' => $request->status_id]);
            $newStatus = Status::find($request->status_id);

            // Create notification for user
            $order->user->notifications()->create([
                'type' => 'order_status_update',
                'data' => json_encode([
                    'message' => 'Your order #' . $order->id . ' status changed from ' .
                        $oldStatus->name . ' to ' . $newStatus->name,
                    'order_id' => $order->id,
                ]),
            ]);

            return $this->sendResponse($order, 'Order status updated successfully');
        } catch (\Exception $e) {
            return $this->sendServerError('Failed to update order status: ' . $e->getMessage());
        }
    }
}
