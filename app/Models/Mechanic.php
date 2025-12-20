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

    // Relasi: mechanic punya banyak booking melalui assignment
    public function mechanicAssignments()
    {
        return $this->hasMany(MechanicAssignment::class);
    }

    public function bookings()
    {
        return $this->belongsToMany(Booking::class, 'mechanic_assignments');
    }
}
