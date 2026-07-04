<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Booking;

class Invoice extends Model
{
    public const STATUS_BELUM_BAYAR         = 'belum_bayar';

    public const STATUS_MENUNGGU_VERIFIKASI = 'menunggu_verifikasi';

    public const STATUS_LUNAS               = 'lunas';

    public const STATUS_DITOLAK             = 'ditolak';

    protected $fillable = [

        'booking_id',

        'invoice_number',

        'service_total',

        'sparepart_total',

        'grand_total',

        'payment_method',

        'payment_status',

        'payment_proof',

        'paid_at',

    ];

    protected $casts = [

        'service_total'   => 'integer',

        'sparepart_total' => 'integer',

        'grand_total'     => 'integer',

        'paid_at'         => 'datetime',

    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function isLunas()
    {
        return $this->payment_status === self::STATUS_LUNAS;
    }

    public function isMenungguVerifikasi()
    {
        return $this->payment_status === self::STATUS_MENUNGGU_VERIFIKASI;
    }

    public function isDitolak()
    {
        return $this->payment_status === self::STATUS_DITOLAK;
    }

    public function isBelumBayar()
    {
        return $this->payment_status === self::STATUS_BELUM_BAYAR;
    }

    public function getFormattedGrandTotalAttribute()
    {
        return 'Rp ' . number_format(
            $this->grand_total,
            0,
            ',',
            '.'
        );
    }

    public function getFormattedServiceTotalAttribute()
    {
        return 'Rp ' . number_format(
            $this->service_total,
            0,
            ',',
            '.'
        );
    }

    public function getFormattedSparepartTotalAttribute()
    {
        return 'Rp ' . number_format(
            $this->sparepart_total,
            0,
            ',',
            '.'
        );
    }
}