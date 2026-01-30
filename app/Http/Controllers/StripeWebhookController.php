<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class StripeWebhookController extends Controller
{
    public function handle(Request $request)
    {

        $event = json_decode($request->getContent());

        $paymentIntent = $event->data->object;

        $userId = $paymentIntent->metadata->user_id;

        $user = User::find($userId);
        if (!$user) {
            return response('User not found', 404);
        }

        if ($event->type === 'payment_intent.succeeded') {
            $user->profile->update([
                'is_verified_account' => true,
            ]);
        }

        return response('Webhook handled', 200);
    }
}
