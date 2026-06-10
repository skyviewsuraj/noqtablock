<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CreditNote extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'loading_order_id',
        'credit_note_number',
        'qr_code_data',
        'authorized_signature',
    ];

    public function loadingOrder()
    {
        return $this->belongsTo(LoadingOrder::class);
    }
}
