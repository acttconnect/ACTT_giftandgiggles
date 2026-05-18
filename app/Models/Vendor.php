<?php

namespace App\Models; // <--- ADD THIS

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable; // Optional, but good for auth models

class Vendor extends Authenticatable
{
    use Notifiable; // Optional

    // Define the table name explicitly if it's not 'vendors'
    protected $table = 'vendors';                

  protected $fillable = [
    'name',
    'email',
    'password',
    'phone',
    'business_name',
    'country',
    'state',
    'district',
    'city',
    'pincode',
    'address',
    'category',
    'business_type',
    'gst_number',
    'gst_percentage',
    'shipping_days',
    'delivery_days',
    'otp',
    'otp_expires_at',
    'status',
    'role',
];

    protected $hidden = ['password'];

    // If a vendor belongs to a master 'User' model, 
    // ensure the relationship is correct
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function products()
{
    return $this->hasMany(Product::class);
}
}