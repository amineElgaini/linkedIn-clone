<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\PaymentIntent;

class AccountVerificationController extends Controller
{

    function show()
    {
        return view("verification.verify-account");
    }

    public function save(Request $request)
    {
        $user = auth()->user();
        Stripe::setApiKey(config('services.stripe.secret'));

        try {
            if (!$request->payment_method) {
                return response()->json(['success' => false, 'error' => 'Payment method missing'], 400);
            }

            $paymentIntent = \Stripe\PaymentIntent::create([
                'amount' => 2000,
                'currency' => 'usd',
                'payment_method' => $request->payment_method,
                'confirmation_method' => 'manual',
                'confirm' => true,
                'payment_method_types' => ['card'],
                'metadata' => [
                    'user_id' => $user->id,
                ],
            ]);

            return response()->json([
                'success' => true,
                'paymentIntent' => $paymentIntent,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
