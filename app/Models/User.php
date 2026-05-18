<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Relation
    public function vendor()
    {
        return $this->hasOne(Vendor::class);
    }

    /**
     * Mass Assignable Fields
     */
    protected $fillable = [
        'name',
        'email',
        'phone',

        // Location
        'country',
        'state',
        'district',
        'city',
        'pincode',
        'address',

        // Social login
        'google_id',
        'facebook_id',

        // Auth
        'password',
        'remember_token',

        // OTP
        'otp',
        'otp_expires_at',

        // System
        'status',
        'role',
    ];

    /**
     * Hidden Fields
     */
    protected $hidden = [
        'password',
        'remember_token',
        'otp', // security 👍
    ];

    /**
     * Casts
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'otp_expires_at' => 'datetime', // important
            'password' => 'hashed',
        ];
    }
}