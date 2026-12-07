<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BillingController;
use App\Http\Controllers\DodoWebhookController;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Public pages. Old .html addresses redirect to the clean address (query kept).

Route::view('/', 'pages.index');
Route::view('/aakash-stereo-imager-vst3', 'pages.aakash-stereo-imager-vst3');
Route::view('/agni-saturator-vst3', 'pages.agni-saturator-vst3');
Route::view('/bandhan-compressor-vst3', 'pages.bandhan-compressor-vst3');
Route::view('/cart', 'pages.cart');
Route::view('/checkout', 'pages.checkout');
Route::view('/dhaar-master-clipper-vst3', 'pages.dhaar-master-clipper-vst3');
Route::view('/dhanush-multiband-compressor-vst3', 'pages.dhanush-multiband-compressor-vst3');
Route::view('/download-vst-plugins', 'pages.download-vst-plugins');
Route::view('/forgot-password', 'pages.forgot-password');
Route::view('/kavach-limiter-vst3', 'pages.kavach-limiter-vst3');
Route::view('/license-agreement', 'pages.license-agreement');
Route::view('/login', 'pages.login');
Route::view('/madhur-de-esser-vst3', 'pages.madhur-de-esser-vst3');
Route::view('/master-suite-rack-vst3-bundle', 'pages.master-suite-rack-vst3-bundle');
Route::get('/my-account', function () {
    return view('pages.my-account', [
        'jvUser' => auth()->user()->only(['name', 'email', 'phone_cc', 'phone', 'country']),
        // null when the user has no plan (or it is cancelled / unpaid): the page then shows only Profile and Subscribe.
        'jvSub' => ($s = auth()->user()->subscription) && $s->grantsAccess() ? ['status' => $s->status, 'plan' => $s->plan] : null,
    ]);
})->middleware('auth');
Route::view('/ojas-vocal-presence-vst3', 'pages.ojas-vocal-presence-vst3');
Route::view('/privacy-policy', 'pages.privacy-policy');
Route::view('/pro-delay-vst3', 'pages.pro-delay-vst3');
Route::view('/reset-password', 'pages.reset-password');
Route::view('/reverb-pro-reverb-vst3', 'pages.reverb-pro-reverb-vst3');
Route::view('/support-faq', 'pages.support-faq');
Route::view('/swara-classic-eq-vst3', 'pages.swara-classic-eq-vst3');
Route::view('/tarang-dynamic-eq-vst3', 'pages.tarang-dynamic-eq-vst3');
Route::view('/terms-of-use', 'pages.terms-of-use');
Route::view('/vst-plugin-subscription', 'pages.vst-plugin-subscription');
Route::view('/vst-plugins', 'pages.vst-plugins');

Route::get('/{page}.html', function (string $page) {
    $pages = ['aakash-stereo-imager-vst3','agni-saturator-vst3','bandhan-compressor-vst3','cart','checkout','dhaar-master-clipper-vst3','dhanush-multiband-compressor-vst3','download-vst-plugins','forgot-password','index','kavach-limiter-vst3','license-agreement','login','madhur-de-esser-vst3','master-suite-rack-vst3-bundle','my-account','ojas-vocal-presence-vst3','privacy-policy','pro-delay-vst3','reset-password','reverb-pro-reverb-vst3','support-faq','swara-classic-eq-vst3','tarang-dynamic-eq-vst3','terms-of-use','vst-plugin-subscription','vst-plugins'];
    abort_unless(in_array($page, $pages, true), 404);
    $q = request()->getQueryString();
    $to = $page === 'index' ? '/' : '/' . $page;
    return redirect($to . ($q ? '?' . $q : ''), 301);
})->where('page', '[a-z0-9-]+');

// Account system (JSON, used by the login / forgot / reset pages)
Route::prefix('auth')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:8,1');
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::middleware('auth')->group(function () {
        Route::post('/profile', [AuthController::class, 'profile']);
        Route::post('/password', [AuthController::class, 'password'])->middleware('throttle:6,1');
    });
    Route::post('/forgot', [AuthController::class, 'forgot'])->middleware('throttle:5,1');
    Route::post('/reset', [AuthController::class, 'reset'])->middleware('throttle:8,1');
});

// Public price/trial settings (the pages also get these inline, this is for apps and the plugin).
Route::get('/api/config', fn () => response()->json(Setting::pricing())->header('Cache-Control', 'public, max-age=60'));

// Admin panel (login required + is_admin)
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::view('/', 'admin.index');
    Route::get('/config', fn () => response()->json(['config' => Setting::pricing()]));
    Route::post('/config', function (Request $request) {
        $data = $request->validate([
            'monthly' => ['required', 'numeric', 'min:1', 'max:1000'],
            'yearly' => ['required', 'numeric', 'min:1', 'max:10000'],
            'trialDays' => ['required', 'integer', 'min:0', 'max:60'],
            'maxComputers' => ['required', 'integer', 'min:1', 'max:20'],
        ]);

        return response()->json(['ok' => true, 'config' => Setting::savePricing($data)]);
    })->middleware('throttle:30,1');
});

// Payments (Dodo). The webhook is called by Dodo, so it has no login and no CSRF; it is protected by its signature.
Route::post('/webhooks/dodo', [DodoWebhookController::class, 'handle']);
Route::middleware('auth')->prefix('billing')->group(function () {
    Route::post('/checkout', [BillingController::class, 'checkout'])->middleware('throttle:10,1');
    Route::post('/cancel', [BillingController::class, 'cancel'])->middleware('throttle:5,1');
});
