<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Checkout extends Model
{
    use HasFactory;

    protected $table = 'checkouts';

    protected $fillable = [
        'user_id',

        // 🔥 Product Snapshot
        'product_id',
        'product_name',
        'product_image',
        'price',
        'actual_price',
        'quantity',

        // 🔥 Pricing
        'subtotal',
        'total_discount',
        'shipping',
        'total',
        'size',
        'color',

        // 🔥 User Details
        'name',
        'phone',
        'address',
        'payment_method',
    ];

    protected $casts = [
        'price'          => 'decimal:2',
        'actual_price'   => 'decimal:2',
        'subtotal'       => 'decimal:2',
        'total_discount' => 'decimal:2',
        'shipping'       => 'decimal:2',
        'total'          => 'decimal:2',
        'quantity'       => 'integer',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
