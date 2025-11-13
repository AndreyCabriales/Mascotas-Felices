<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'product_id',
        'quantity',
        'unit_price',
        'subtotal',
    ];

    public function report()
    {
        return $this->belongsTo(Report::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
