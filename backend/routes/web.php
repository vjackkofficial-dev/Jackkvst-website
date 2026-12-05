<?php

use App\Http\Controllers\AuthController;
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
Route::view('/my-account', 'pages.my-account')->middleware('auth');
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
    Route::post('/forgot', [AuthController::class, 'forgot'])->middleware('throttle:5,1');
    Route::post('/reset', [AuthController::class, 'reset'])->middleware('throttle:8,1');
});
