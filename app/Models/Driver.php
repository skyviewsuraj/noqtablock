<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Driver extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'branch_id', 'name', 'name_ar', 'mobile', 'vehicle_number', 'vehicle_type', 'status'
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }
}
