<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    //
    protected $fillable = [
        'customer_id',
        'date',
        'total_harga',
        'tax_rate',
        'tax_amount',
        'discount',
        'discount_amount',
        'total_payment',
        'status',
        'payment_method',
        'payment_status'
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function orderdetail()
    {
        return $this->hasMany(OrderDetail::class);
    }

    protected static function booted()
    {
        static::updated(function ($order) {

            $originalStatus = $order->getOriginal('status');

            if ($order->isDirty('status') && $order->status === 'completed') {
                foreach ($order->orderdetail as $detail) {
                    $product = $detail->product;
                    if ($product) {
                        $product->decrement('stock', $detail->qty);
                    }
                }
            }

            if ($order->isDirty('status') && $originalStatus === 'completed' && $order->status === 'cancelled') {
                foreach ($order->orderdetail as $detail) {
                    $product = $detail->product;
                    if ($product) {
                        $product->increment('stock', $detail->qty);
                    }
                }
            }
        });
    }
}
