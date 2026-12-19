<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'stock_30',
        'stock_50',
        'category',
        'name',
        'brand',
        'image',
        'description',
        'price_30',
        'old_price_30',
        'price_50',
        'badge',
        'gender',
        'top',
        'heart',
        'base',
        'illustrative_image',
    ];

    protected $casts = [
        'price_30' => 'decimal:2',
        'old_price_30' => 'decimal:2',
        'price_50' => 'decimal:2',
        'illustrative_image' => 'boolean',
    ];
}