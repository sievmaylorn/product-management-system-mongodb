<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Product extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'products';

    protected $fillable = [
        'name',
        'image',
        'description',
        'price',
        'stock',
        'category_id',
        'user_id'
    ];

    protected $casts = [
        'price' => 'float',
        'stock' => 'integer'
    ];

    /**
     * Get the category that owns the product.
     */
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', '_id');
    }

    /**
     * Get the user/admin who created the product.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', '_id');
    }
}