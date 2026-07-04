<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookingSparepart extends Model
{
    protected $table = 'booking_spareparts';

    protected $fillable = [
        'booking_id',
        'sparepart_id',
        'qty',
        'price',
        'subtotal',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function sparepart()
    {
        return $this->belongsTo(Sparepart::class);
    }


    protected static function boot()
    {
        parent::boot();

        static::saving(function ($item) {

            $item->subtotal = ($item->qty ?? 0) * ($item->price ?? 0);
        });
    }
}