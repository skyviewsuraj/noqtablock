<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name', 'name_ar', 'mobile', 'vat_number', 'id_number', 
        'city', 'area', 'address', 'notes'
    ];

    public function orders()
    {
        return $this->hasMany(LoadingOrder::class);
    }
}
