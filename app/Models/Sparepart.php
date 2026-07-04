<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Sparepart extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'price',
        'stock',
        'image',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'price' => 'integer',
        'stock' => 'integer',
        'is_active' => 'boolean',
    ];

    public function bookingSpareparts()
    {
        return $this->hasMany(BookingSparepart::class);
    }

    public function bookings()
    {
        return $this->belongsToMany(Booking::class, 'booking_spareparts')
                    ->withPivot('qty','price')
                    ->withTimestamps();
    }

    public function isAvailable()
    {
        return $this->stock > 0 && $this->is_active;
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active','>', 0);
    }
}