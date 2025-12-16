<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    //
    protected $fillable=[
        'shop_id',
        'shopify_order_id',
        'payload',
        'total_price',
        'currency',
        'status'
    ];
    public function shop(){
        return $this->belongsTo(Shop::class);
    }
}
