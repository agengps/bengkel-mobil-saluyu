<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    // =====================
    // STATUS CONSTANT
    // =====================
    public const STATUS_MENUNGGU  = 'menunggu';
    public const STATUS_DISETUJUI = 'disetujui';
    public const STATUS_DITOLAK   = 'ditolak';
    public const STATUS_SELESAI   = 'selesai';

    protected $fillable = [
        'user_id',
        'service_id',
        'vehicle_name',
        'plate_number',
        'phone_number',
        'booking_date',
        'status',
        'rejection_reason',
        'finished_at',
    ];

    protected $casts = [
        'booking_date' => 'datetime',
        'finished_at'  => 'datetime',
    ];

    // =====================
    // HELPER STATUS
    // =====================
    public function isMenunggu()
    {
        return $this->status === self::STATUS_MENUNGGU;
    }

    public function isDisetujui()
    {
        return $this->status === self::STATUS_DISETUJUI;
    }

    public function isDitolak()
    {
        return $this->status === self::STATUS_DITOLAK;
    }

    public function isSelesai()
    {
        return $this->status === self::STATUS_SELESAI;
    }

    // =====================
    // RELATION
    // =====================
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
    public function mechanicAssignment()
    {
        return $this->hasOne(MechanicAssignment::class);
    }

}
