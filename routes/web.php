<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebhookController;
use App\Http\Controllers\Auth\ShopifyAuthController;
use App\Services\ShopifyService;
use App\Services\WebhookService;

Route::get('/auth/install', [ShopifyAuthController::class, 'install']);
    

Route::get('/auth/callback', [ShopifyAuthController::class, 'callback'])
    ->middleware('shopify.hmac');
Route::post('/webhooks/products/create', [WebhookController::class, 'product'])
    ->middleware(['verify.shopify.webhook', 'identify.webhook.shop']);

Route::post('/webhooks/orders/create', [WebhookController::class, 'order'])
    ->middleware(['identify.webhook.shop']);
Route::view('/', 'welcome');


Route::view('/', 'welcome');
Route::middleware('auth')->get('/dashboard', function () {
   // dd(auth()->user()->shop);
    // $shopifyService = new ShopifyService();
    // $webhookService = new WebhookService($shopifyService);
    // $shop = auth()->user()->shop;
    // $webhookService->registerAll($shop);
    return view('dashboard');

});

//Route::view('/', 'dashboard');
