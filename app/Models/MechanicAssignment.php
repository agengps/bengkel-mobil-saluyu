<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MechanicAssignment extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'mechanic_id',
        'assigned_at',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function mechanic()
    {
        return $this->belongsTo(Mechanic::class);
    }
}
