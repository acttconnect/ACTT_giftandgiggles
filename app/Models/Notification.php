<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'message',
        'type',
        'sender_id',
        'target_type'
    ];

    // Relationship
    public function users()
    {
        return $this->hasMany(NotificationUser::class);
    }
}