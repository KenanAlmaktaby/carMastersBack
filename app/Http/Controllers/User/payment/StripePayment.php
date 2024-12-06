<?php

namespace App\Http\Controllers\user\payment;

use App\Http\Controllers\Controller;
use App\Models\book_car_for_rent;
use App\Models\payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Stripe\Stripe;
use Stripe\StripeClient;

class StripePayment extends Controller
{
    public function processPayment(Request $request,$bookCarForRentId)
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
            return response()->json(['message' => $validator->errors()], 400);
        }
        try {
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
                'description' => $request->description,
                'metadata' => [
                    'name' => $name,
                    'email' => $email,
                ]
            ]);

            $bookCarForRent = book_car_for_rent::find($bookCarForRentId);

            if ($bookCarForRent) {
                $priceAfterModification = $bookCarForRent->Price_After_Modification;

                if ($priceAfterModification == $response->amount) {
                    $payment = new Payment([
                        'Price_Card' => $response->amount,
                        'Price_Type' => 'SAR',
                        'book_id' => $bookCarForRentId,
                    ]);
                    $payment->save();

                    return response()->json([
                        'message' => 'Full amount paid. Payment successful.',
                        'status' => $response->status,
                        'amount' => $response->amount,
                        'data' => $response
                    ]);
                } else {
                    return response()->json(['message' => 'Payment amount does not match.']);
                }
            } else {
                return response()->json(['message' => 'Book car for rent not found.']);
            }
        } catch (\Exception $e) {
            return response()->json(['response' => 'error ' . $e->getMessage()], 500);
        }
    }
}
