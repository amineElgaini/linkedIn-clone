<?php

use App\Http\Controllers\AccountVerificationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StripeWebhookController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use Stripe\Stripe;
use Stripe\PaymentIntent;

// Route::get('/stripe-test', function() {
//     try {
//         Stripe::setApiKey(config('services.stripe.secret'));
//         $pi = PaymentIntent::create([
//             'amount' => 1000,
//             'currency' => 'usd',
//         ]);
//         return $pi;
//     } catch (\Exception $e) {
//         return $e->getMessage();
//     }
// });

Route::get('/lang/{locale}', function ($locale) {
    if (!in_array($locale, ['en', 'ar'])) {
        $locale = 'en';
    }
    session(['locale' => $locale]);
    app()->setLocale($locale);
    return redirect()->back();
});


Route::get('/dashboard', [function () {
    return redirect()->route('profiles_search');
}])->middleware(['auth', 'verified'])->name('dashboard');

Route::post('/stripe/webhook', [StripeWebhookController::class, 'handle']);
Route::get('account/verification', [AccountVerificationController::class, 'show'])->name("account.verification.show");

Route::post('/payment', [AccountVerificationController::class, 'save'])->name('payment.process');

Route::get('/profiles_search', [HomeController::class, 'index'])->middleware(['auth', 'verified'])->name('profiles_search');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';

Route::fallback(function () {

    if (!Auth::check()) {
        return redirect()->route('login');
    }

    $user = Auth::user();

    switch ($user->role) {
        case 'recruiter':
            return redirect()->route('profiles_search');
        case 'job_seeker':
            return redirect()->route('profiles_search');
        default:
            return redirect()->route('profiles_search'); // fallback for unknown roles
    }
});
