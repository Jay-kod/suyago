<?php

use App\Livewire\Auth\ForgotPassword;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register as CustomerRegister;
use App\Livewire\Vendor\Auth\Register as VendorRegister;
use App\Livewire\Rider\Auth\Register as RiderRegister;
use App\Livewire\Auth\ResetPassword;
use App\Livewire\Auth\VerifyEmail;
use App\Livewire\Vendor\OnboardingWizard;
use App\Livewire\Rider\Onboarding as RiderOnboarding;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

use App\Livewire\Home;
use App\Livewire\Browse;
use App\Livewire\ShopShow;
use App\Livewire\Checkout;
use App\Livewire\OrderTracking;
use App\Livewire\CustomerDashboard;

Route::get('/', Home::class)->name('home');
Route::get('/browse', Browse::class)->name('browse');
Route::get('/shop/{shop:slug}', ShopShow::class)->name('shop.show');

Route::middleware('guest')->group(function () {
    Route::get('/register', CustomerRegister::class)->name('register');
    Route::get('/login', Login::class)->name('login');
    Route::get('/forgot-password', ForgotPassword::class)->name('password.request');
    Route::get('/reset-password/{token}/{email}', ResetPassword::class)->name('password.reset');
    Route::get('/vendor/register', VendorRegister::class)->name('vendor.register');
    Route::get('/rider/register', RiderRegister::class)->name('rider.register');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/checkout', Checkout::class)->name('checkout');
    
    Route::get('/email/verify', VerifyEmail::class)
        ->name('verification.notice');

    Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
        $request->fulfill();
        return redirect('/dashboard');
    })->middleware(['signed'])->name('verification.verify');

    Route::get('/dashboard', CustomerDashboard::class)->middleware('verified')->name('dashboard');
    Route::get('/order/track/{reference}', OrderTracking::class)->name('order.track');

    Route::get('/vendor/onboarding', OnboardingWizard::class)->name('vendor.onboarding');
    Route::get('/vendor/dashboard', \App\Livewire\Vendor\Dashboard::class)->name('vendor.dashboard');
    Route::get('/vendor/orders', \App\Livewire\Vendor\OrderManagement::class)->name('vendor.orders');
    Route::get('/vendor/menu', \App\Livewire\Vendor\MenuManager::class)->name('vendor.menu');
    Route::get('/vendor/financials', \App\Livewire\Vendor\FinancialDashboard::class)->name('vendor.financials');
    Route::get('/vendor/marketing', \App\Livewire\Vendor\MarketingManager::class)->name('vendor.marketing');
    Route::get('/rider/onboarding', RiderOnboarding::class)->name('rider.onboarding');

    Route::post('/logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    })->name('logout');
});


// Admin Auth Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', \App\Livewire\Admin\Auth\Login::class)->middleware('guest')->name('login');
    Route::get('/two-factor-challenge', \App\Livewire\Admin\Auth\TwoFactorChallenge::class)->name('two-factor');

    Route::middleware(['auth', 'role:admin|super-admin'])->group(function () {
        Route::get('/dashboard', function () {
            return 'admin dashboard';
        })->name('dashboard');
        
        Route::get('/profile/two-factor-setup', \App\Livewire\Admin\Profile\TwoFactorSetup::class)->name('profile.two-factor-setup');
    });
});

// Paystack Payment Return Callback
Route::get('/payment/callback', function (Request $request) {
    $paystackService = app(\App\Services\PaystackService::class);
    $paymentDetails = $paystackService->verifyPayment();
    
    if ($paymentDetails && $paymentDetails['data']['status'] === 'success') {
        return redirect()->route('dashboard')->with('success', 'Payment successful!');
    }
    
    return redirect()->route('dashboard')->with('error', 'Payment failed or cancelled.');
})->name('payment.callback');

