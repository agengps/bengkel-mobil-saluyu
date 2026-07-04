<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice Bengkel</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            background:#eef3f9;
            font-family:'Segoe UI',sans-serif;
            padding:30px;
            color:#1e293b;
        }

        .top-action{
            display:flex;
            justify-content:flex-end;
            margin-bottom:20px;
        }

        .print-btn{
            background:#0d6efd;
            color:white;
            border:none;
            padding:12px 22px;
            border-radius:10px;
            font-size:14px;
            font-weight:600;
            cursor:pointer;
            transition:.2s;
            box-shadow:0 5px 15px rgba(13,110,253,.20);
        }

        .print-btn:hover{
            background:#0b5ed7;
        }

        .invoice{
            max-width:850px;
            margin:auto;
            background:white;
            border-radius:20px;
            overflow:hidden;
            box-shadow:0 10px 30px rgba(0,0,0,.08);
        }

        .invoice-header{
            background:linear-gradient(135deg,#0d6efd,#0047b3);
            padding:30px;
            color:white;
            position:relative;
        }

        .invoice-header h1{
            font-size:42px;
            letter-spacing:1px;
            margin-bottom:12px;
        }

        .invoice-header p{
            line-height:1.7;
            font-size:14px;
        }

        .invoice-status{
            position:absolute;
            top:30px;
            right:30px;
            padding:10px 18px;
            border-radius:50px;
            font-size:12px;
            font-weight:700;
            border:1px solid rgba(255,255,255,.25);
            backdrop-filter:blur(5px);
        }

        .status-selesai{
            background:rgba(25,135,84,.25);
        }

        .status-pending{
            background:rgba(255,193,7,.25);
        }

        .status-batal{
            background:rgba(220,53,69,.25);
        }

        .invoice-body{
            padding:30px;
        }

        .invoice-info{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
            gap:15px;
            margin-bottom:30px;
        }

        .info-card{
            border:1px solid #e5edf7;
            background:#f8fbff;
            border-radius:14px;
            padding:16px;
        }

        .info-label{
            font-size:12px;
            color:#64748b;
            margin-bottom:8px;
        }

        .info-value{
            font-size:16px;
            font-weight:700;
            color:#0f172a;
            line-height:1.5;
        }

        .section-title{
            font-size:24px;
            font-weight:700;
            margin-bottom:15px;
            color:#0d6efd;
        }

        table{
            width:100%;
            border-collapse:collapse;
            margin-bottom:25px;
        }

        table thead{
            background:#f1f5ff;
        }

        table th{
            padding:12px;
            text-align:left;
            font-size:13px;
            color:#334155;
        }

        table td{
            padding:14px 12px;
            border-bottom:1px solid #e5e7eb;
            font-size:13px;
        }

        .text-right{
            text-align:right;
        }

        .empty{
            text-align:center;
            padding:25px !important;
            color:#64748b;
        }

        .note{
            margin-top:5px;
            font-size:11px;
            color:#64748b;
        }

        .summary{
            width:320px;
            margin-left:auto;
            margin-top:10px;
        }

        .summary table td{
            border:none;
            padding:8px 0;
            font-size:14px;
        }

        .summary table tr:last-child td{
            border-top:1px dashed #cbd5e1;
            padding-top:12px;
            font-weight:700;
        }

        .summary-total{
            margin-top:15px;
            background:linear-gradient(135deg,#0d6efd,#0052cc);
            color:white;
            border-radius:14px;
            padding:18px 22px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            font-size:20px;
            font-weight:700;
            box-shadow:0 8px 20px rgba(13,110,253,.20);
        }

        .footer{
            margin-top:25px;
            padding-top:15px;
            border-top:1px dashed #cbd5e1;
            text-align:center;
            color:#64748b;
            font-size:12px;
            line-height:1.7;
        }

        @media print{

            @page{
                size:A4;
                margin:10mm;
            }

            body{
                background:white;
                padding:0;
                font-size:12px;
            }

            .top-action{
                display:none;
            }

            .invoice{
                max-width:100%;
                border-radius:0;
                box-shadow:none;
                page-break-inside:avoid;
            }

            .invoice-header{
                padding:22px;
            }

            .invoice-header h1{
                font-size:34px;
            }

            .invoice-header p{
                font-size:12px;
            }

            .invoice-status{
                top:20px;
                right:20px;
                padding:8px 14px;
                font-size:10px;
            }

            .invoice-body{
                padding:20px;
            }

            .invoice-info{
                gap:10px;
                margin-bottom:20px;
            }

            .info-card{
                padding:12px;
                border-radius:10px;
            }

            .info-label{
                font-size:10px;
            }

            .info-value{
                font-size:14px;
            }

            .section-title{
                font-size:20px;
                margin-bottom:10px;
            }

            table{
                margin-bottom:15px;
            }

            table th{
                padding:8px;
                font-size:11px;
            }

            table td{
                padding:8px;
                font-size:11px;
            }

            .summary{
                width:280px;
            }

            .summary table td{
                font-size:12px;
            }

            .summary-total{
                font-size:16px;
                padding:14px 18px;
                border-radius:10px;
            }

            .footer{
                margin-top:15px;
                padding-top:10px;
                font-size:10px;
                page-break-inside:avoid;
            }

        }

    </style>
</head>

<body>

<div class="top-action">

    <button onclick="window.print()" class="print-btn">
        🖨 Print Invoice
    </button>

</div>

@php

    $invoiceNumber = optional($booking->invoice)->invoice_number
        ?? 'INV-' . date('Ymd') . '-' . str_pad($booking->id, 3, '0', STR_PAD_LEFT);

    $statusClass = 'status-pending';

    if ($booking->status == 'selesai') {
        $statusClass = 'status-selesai';
    }

    if ($booking->status == 'ditolak') {
        $statusClass = 'status-batal';
    }

    $paymentStatus = strtolower(trim($booking->payment_status));

    if ($paymentStatus == 'lunas') {
        $paymentLabel = 'Lunas';
    } elseif ($paymentStatus == 'pending') {
        $paymentLabel = 'Menunggu Pembayaran';
    } elseif ($paymentStatus == 'ditolak') {
        $paymentLabel = 'Pembayaran Ditolak';
    } else {
        $paymentLabel = 'Belum Bayar';
    }

    $servicePrice   = $booking->service_price ?? 0;
    $sparepartTotal = $booking->sparepart_price ?? 0;
    $grandTotal     = $booking->grand_total ?? 0;
    $serviceTotal = $servicePrice;

@endphp

<div class="invoice">

    <div class="invoice-header">

        <div class="invoice-status {{ $statusClass }}">
            STATUS : {{ strtoupper($booking->status) }}
        </div>

        <h1>INVOICE</h1>

        <p>
            <strong>Bengkel Mobil Saluyu</strong><br>
            Jl. Kp. Kandang, Hegarmukti, Kec. Cikarang Pusat,<br>
            Telp : 0838-9614-6678
        </p>

    </div>

    <div class="invoice-body">

        <div class="invoice-info">

            <div class="info-card">
                <div class="info-label">Invoice Number</div>
                <div class="info-value">{{ $invoiceNumber }}</div>
            </div>

            <div class="info-card">
                <div class="info-label">Customer</div>
                <div class="info-value">{{ $booking->user->name }}</div>
            </div>

            <div class="info-card">
                <div class="info-label">Tanggal Booking</div>
                <div class="info-value">
                    {{ $booking->booking_date
                        ? \Carbon\Carbon::parse($booking->booking_date)->format('d M Y')
                        : '-' }}
                </div>
            </div>

            <div class="info-card">
                <div class="info-label">Kendaraan</div>
                <div class="info-value">
                    {{ $booking->vehicle_name ?? '-' }}
                </div>
            </div>

            <div class="info-card">
                <div class="info-label">No Plat</div>
                <div class="info-value">
                    {{ strtoupper($booking->plate_number ?? '-') }}
                </div>
            </div>

            <div class="info-card">
                <div class="info-label">Status Pembayaran</div>
                <div class="info-value">
                    {{ $paymentLabel }}
                </div>
            </div>

        </div>

      <div class="section-title">
    Detail Pekerjaan
</div>

<table>

    <thead>
        <tr>
            <th>Deskripsi</th>
            <th width="220" class="text-right">Biaya</th>
        </tr>
    </thead>

    <tbody>

        <tr>

            <td>

                <strong>
                    {{ $booking->service->name ?? '-' }}
                </strong>

                @if($booking->keterangan)

                    <div class="note mt-1">
                        {{ $booking->keterangan }}
                    </div>

                @endif

            </td>

            <td class="text-right">

                Rp {{ number_format($servicePrice,0,',','.') }}

            </td>

        </tr>

    </tbody>

</table>

        <div class="section-title">
            Sparepart Digunakan
        </div>

        <table>

            <thead>

                <tr>
                    <th>Nama Sparepart</th>
                    <th width="80">Qty</th>
                    <th width="150" class="text-right">Harga</th>
                    <th width="150" class="text-right">Subtotal</th>
                </tr>

            </thead>

            <tbody>

                @forelse($booking->spareparts as $item)

                @php
                    $subtotal = $item->qty * $item->price;
                @endphp

                <tr>

                    <td>{{ $item->sparepart->name ?? '-' }}</td>

                    <td>{{ $item->qty }}</td>

                    <td class="text-right">
                        Rp {{ number_format($item->price,0,',','.') }}
                    </td>

                    <td class="text-right">
                        Rp {{ number_format($subtotal,0,',','.') }}
                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="4" class="empty">
                        Tidak ada sparepart digunakan
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

        <div class="summary">

    <table>

        <tr>
            <td>Total Jasa Service</td>
            <td class="text-right">
                Rp {{ number_format($serviceTotal,0,',','.') }}
            </td>
        </tr>

        <tr>
            <td>Total Sparepart</td>
            <td class="text-right">
                Rp {{ number_format($sparepartTotal,0,',','.') }}
            </td>
        </tr>

        <tr>
            <td>Grand Total</td>
            <td class="text-right">
                Rp {{ number_format($grandTotal,0,',','.') }}
            </td>
        </tr>

    </table>

    <div class="summary-total">

        <span>Grand Total</span>

        <span>
            Rp {{ number_format($grandTotal,0,',','.') }}
        </span>

    </div>

</div>

        <div class="footer">

            Terima kasih telah mempercayakan kendaraan Anda kepada Bengkel Mobil Saluyu.<br>

            Invoice ini dibuat otomatis oleh sistem.

        </div>

    </div>

</div>

</body>
</html>