<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'receipt',
        'razorpay_order_id',
        'razorpay_payment_id',
        'razorpay_signature',
        'coupon_id',
    
        // amounts
        'amount',
        'base_amount',
        'tax_percentage',
        'tax_amount',
    
        'currency',
        'status',
        'payload',
        'invoice_sent_at',
    ];
    

    protected $casts = [
        'payload' => 'array',
        'amount' => 'integer',
    ];

    // relationship
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function coupon()
{
    return $this->belongsTo(Coupon::class);
}
}
