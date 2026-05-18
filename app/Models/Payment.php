<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    // Kaunse fields direct insert ho sakte hain
    protected $fillable = [
        'vendor_id',
        'order_id',
        'amount',
        'status',
        'payment_method',
        'notes'
    ];

    /**
     * Get the vendor that owns the payment.
     */
    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }
}