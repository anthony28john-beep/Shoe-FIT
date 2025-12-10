<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'product_id',
        'name',
        'qty',
        'price',
        'total'
    ];

    public function product()
    {
        return $this->belongsTo(\App\Models\Product::class, 'product_id');
    }

    public function order()
    {
        return $this->belongsTo(\App\Models\Order::class, 'order_id');
    }

    // One OrderItem has one Feedback (if you record per order_item)
    public function feedback()
    {
        return $this->hasOne(\App\Models\Feedback::class, 'order_item_id');
    }
}
