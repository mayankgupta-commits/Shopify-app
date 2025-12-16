<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class Shop extends Model
{
    
    protected $fillable = [
        'domain',
        'shopify_shop_id',
        'access_token',
        'name',
        'email',
        'currency',
        'plan',
        'is_active',
        'isntalled_at',
        'uninstalled_at',
    ];

    public function user(){
        return $this->hasMany(User::class);
    }
    
    public function order(){
        return $this->hasMany(Order::class);
    }
}
