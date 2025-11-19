<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'product_id',
        'total',
        'status',
        'payment_method',
        'paid_at',
    ];

    // 🔹 Un pedido tiene muchos items (productos comprados)
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    // 🔹 Un pedido pertenece a un usuario (cliente)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // 🔹 Calcula el total automáticamente a partir de los items
    public function getCalculatedTotalAttribute()
    {
        return $this->items->sum(fn($item) => $item->price * $item->quantity);
    }

    // 🔹 Verifica si el pedido ya está pagado
    public function getIsPaidAttribute()
    {
        return !is_null($this->paid_at);
    }
}
