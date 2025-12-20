<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'start_price',
        'is_active',
    ];
   
    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Relasi: 1 service bisa dimiliki banyak booking
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    
}
