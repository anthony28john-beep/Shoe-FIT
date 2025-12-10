<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
    'user_id',
    'order_number',
    'paypal_order_id',
    'name',
    'address',
    'city',
    'barangay',
    'zip',
    'total',
    'status',
    'feedback',
    'rating'
];


   public function items()
{
    return $this->hasMany(\App\Models\OrderItem::class, 'order_id');
}

public function user()
{
    return $this->belongsTo(User::class, 'user_id');
}

}
