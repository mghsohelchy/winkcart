<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id','name','email','phone','address',
        'total','status','payment_method',
    ];

    protected $casts = [
        'total' => 'integer',
    ];

    /** Relations */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    /** Helpers */
    public function recalcTotal(): void
    {
        $sum = $this->items->sum('subtotal');
        $this->total = (int) $sum;
        $this->save();
    }
}
