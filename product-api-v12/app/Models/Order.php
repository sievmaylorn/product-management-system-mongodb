<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Order extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'orders';

    protected $fillable = [
        'user_id',
        'items',
        'total_price',
        'shipping_address',
        'payment_status',  // 'pending', 'paid', 'failed'
        'payment_method',  // 'cash_on_delivery', 'card', 'khqr'
        'order_status'     // 'pending', 'processing', 'shipped', 'delivered', 'cancelled'
    ];

    protected $casts = [
        'items'            => 'array',
        'shipping_address' => 'array',
        'total_price'      => 'float',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', '_id');
    }
}