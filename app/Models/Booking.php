<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Service;
use App\Models\MechanicAssignment;
use App\Models\BookingSparepart;
use App\Models\Invoice;

class Booking extends Model
{
    public const STATUS_MENUNGGU  = 'menunggu';
    public const STATUS_DISETUJUI = 'disetujui';
    public const STATUS_DIPROSES  = 'diproses';
    public const STATUS_SELESAI   = 'selesai';
    public const STATUS_DITOLAK   = 'ditolak';

    protected $fillable = [

        'user_id',
        'service_id',
        'vehicle_name',
        'plate_number',
        'complaint',
        'phone_number',
        'booking_date',
        'address',
        'status',
        'rejection_reason',
        'finished_at',
        'bukti',
        'payment_status',
        'order_id',
        'service_price',
        'sparepart_price',
        'grand_total',
        'harga',
        'keterangan',
    ];

    protected $casts = [

        'booking_date' => 'datetime',
        'finished_at'  => 'datetime',

    ];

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

    public function spareparts()
    {
        return $this->hasMany(BookingSparepart::class);
    }

    public function invoice()
    {
        return $this->hasOne(Invoice::class);
    }

    public function getServicePriceAttribute(mixed $value)
    {
        if ($value && $value > 0) {
            return $value;
        }

        return $this->service->price
            ?? $this->service->start_price
            ?? 0;
    }

    public function getSparepartPriceAttribute(mixed $value)
    {
        if ($value && $value > 0) {
            return $value;
        }

        return $this->spareparts->sum(function ($item) {

            return ($item->qty ?? 0) * ($item->price ?? 0);

        });
    }

   
    public function getGrandTotalAttribute(mixed $value)
    {
        if ($value && $value > 0) {
            return $value;
        }

        return
            $this->service_price + $this->sparepart_price + ($this->harga ?? 0);
    }

    public function getFormattedGrandTotalAttribute()
    {
        return 'Rp ' . number_format(
            $this->grand_total ?? 0,
            0,
            ',',
            '.'
        );
    }
}