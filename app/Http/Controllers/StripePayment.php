<?php

namespace App\Http\Controllers;

use App\Models\Orders;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Stripe\Stripe;
use Stripe\StripeClient;

class StripePayment extends BaseController
{
    public function processPayment(Request $request,$orderId)
    {
        $validator = Validator::make($request->all(), [
            'number'=> 'required|string',
            'exp_month'=> 'required|string',
            'exp_year'=> 'required|string',
            'cvc'=> 'required|string',
            'amount' => 'required|string',
            'description' => 'required|string',
            'name' => 'required|string',
            'email' => 'required|string',
        ]);

        if ($validator->fails()) {
            return $this->sendError($validator->errors());
        }
        try {

            $order = Orders::findOrFail($orderId);

            // Verify amount matches
            if ($order->total_amount != $request->amount) {
                return response()->json(['error' => 'Amount mismatch'], 400);
            }

            $number = $request->number;
            $exp_month = $request->exp_month;
            $exp_year = $request->exp_year;
            $cvc = $request->cvc;
            $name = $request->name;
            $email = $request->email;

            $stripe = new StripeClient(
                config('stripe.stripe_pk')
            );

            $res = $stripe->tokens->create(
                [
                    'card'=>[
                        'number' =>$number,
                        'exp_month' => $exp_month,
                        'exp_year' => $exp_year,
                        'cvc' => $cvc,
                        'name' =>$name,
                    ],
                ]
            );

            $stripe = new StripeClient(
                config('stripe.stripe_sk'));


            Stripe::setApiKey(config('stripe.stripe_sk'));
            $response = $stripe->charges->create([
                'amount' => $request->amount,
                'currency' => 'usd',
                'source' => $res->id,
                'description' => "Payment for order #$orderId",
                'metadata' => [
                    'name' => $name,
                    'email' => $email,
                ]
            ]);

            $order->update([
                'payment_status' => 'paid',
            ]);

            return $this->sendResponse($order , "Payment successful");

        } catch (\Exception $e) {
            return $this->sendServerError( 'Server Error : ' . $e->getMessage());
        }
    }
}
