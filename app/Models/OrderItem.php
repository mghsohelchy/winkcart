<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id','product_id','price','qty','subtotal',
    ];

    protected $casts = [
        'price'    => 'integer',
        'qty'      => 'integer',
        'subtotal' => 'integer',
    ];

    /** Relations */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /** Boot to auto-calc subtotal if missing */
    protected static function booted()
    {
        static::saving(function (OrderItem $item) {
            if (is_null($item->subtotal)) {
                $item->subtotal = (int) ($item->price * $item->qty);
            }
        });
    }
}
