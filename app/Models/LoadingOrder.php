<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LoadingOrder extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'branch_id',
        'customer_id',
        'driver_id',
        'sales_rep_id',
        'credit_note_number',
        'status',
        'subtotal',
        'vat_amount',
        'total_amount',
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    public function salesRep()
    {
        return $this->belongsTo(User::class, 'sales_rep_id');
    }

    public function items()
    {
        return $this->hasMany(LoadingOrderItem::class);
    }

    public function creditNote()
    {
        return $this->hasOne(CreditNote::class);
    }

    // Auto-generate Credit Note Number on creation
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($order) {
            if (empty($order->credit_note_number)) {
                $year = date('Y');
                $latest = static::whereYear('created_at', $year)->latest('id')->first();
                $sequence = $latest ? intval(substr($latest->credit_note_number, -6)) + 1 : 1;
                $order->credit_note_number = 'CN-' . $year . '-' . str_pad($sequence, 6, '0', STR_PAD_LEFT);
            }
        });
    }
}
