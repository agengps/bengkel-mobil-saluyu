<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MechanicAssignment extends Model
{
    use HasFactory;

    protected $table = 'mechanic_assignments';

    protected $fillable = [
        'booking_id',
        'mechanic_id',
        'assigned_at',
    ];

    protected $casts = [
        'assigned_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function mechanic()
    {
        return $this->belongsTo(Mechanic::class);
    }

    public function isAssigned()
    {
        return !is_null($this->assigned_at);
    }
}