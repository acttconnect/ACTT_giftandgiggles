<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
protected $fillable = [
    'user_id',
    'name',
    'phone',
    'address',
    'payment_method',
    'payment_status',
    'gst_amount', 
    'shipping',
    'total',
    'status',
    'shipping_days',
    'delivery_days'
];




    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id'); 
      
    }
}
