<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SparepartSale extends Model
{
    use HasFactory;

    protected $fillable = [
        'sparepart_id',
        'customer_name',
        'qty',
        'total_price',
    ];

    public function sparepart()
    {
        return $this->belongsTo(Sparepart::class);
    }
}