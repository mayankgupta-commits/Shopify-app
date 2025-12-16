<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Shop;

//to identify shop from header of shopify webhook
class IdentifyShopFromWebhook
{
    public function handle($request, Closure $next)
    {

        $domain = $request->header('X-Shopify-Shop-Domain');

        if (!$domain) {
            Log::error('Shop domain missing in webhook');
            abort(400, 'Shop domain missing');
        }

        $shop = Shop::where('domain', $domain)->first();

        if (!$shop) {
            Log::error('Shop not found for webhook', ['domain' => $domain]);
            abort(404, 'Shop not  found');
        }

        Log::info('Webhook shop identified',[ 'shop_id' => $shop->id ]);

        $request->merge(['shop' => $shop]);

        return $next($request);
    }
}
