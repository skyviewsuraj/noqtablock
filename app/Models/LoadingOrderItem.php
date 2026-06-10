<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoadingOrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'loading_order_id',
        'product_id',
        'quantity',
        'unit_price',
        'total',
    ];

    public function loadingOrder()
    {
        return $this->belongsTo(LoadingOrder::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
