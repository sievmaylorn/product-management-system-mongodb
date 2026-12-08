<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Cart extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'carts';

    protected $fillable = [
        'user_id',
        'items',
        'total_price'
    ];

    // Default values for newly instantiated Cart instances
    protected $attributes = [
        'items' => [],
        'total_price' => 0.00,
    ];

    protected $casts = [
        'total_price' => 'float',
        'items'       => 'array'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', '_id');
    }
}