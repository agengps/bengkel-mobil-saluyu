<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mechanic extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'skill',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function mechanicAssignments()
    {
        return $this->hasMany(MechanicAssignment::class);
    }

    public function bookings()
    {
        return $this->belongsToMany(Booking::class, 'mechanic_assignments')
                    ->withPivot('assigned_at')
                    ->withTimestamps();
    }

    public function isActive()
    {
        return $this->is_active;
    }
}