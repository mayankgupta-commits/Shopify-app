<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Shop;
use Illuminate\Support\Facades\Log;

class OrderService
{
    public function saveFromWebhook(Shop $shop, array $payload)
    { 
        // data save hone se pehle log
        Log::info('Saving order from webhook', [
            'shop_id' => $shop->id,
            'shopify_order_id' => $payload['id'] ?? null
        ]);

        //if same order comes,it will gets updated(idempotent method)
        $order =  Order::updateOrCreate(
            ['shopify_order_id' => $payload['id']],
            [
                'shop_id' => $shop->id,
                'total_price' => $payload['total_price'] ?? null,
                'currency' => $payload['currency'] ?? null,
                'customer_email' => $payload['customer']['email'] ?? null,
                'status' => $payload['financial_status'] ?? null,
            ]
        );
        
        //save hone ke baad log
        Log::info('Order record saved', [
            'shopify_order_id' => $order->id
        ]);

        return $order;
    }
}
