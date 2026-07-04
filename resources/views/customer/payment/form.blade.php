@extends('layouts.customer')

@section('content')

<style>
.payment-section{
    min-height:85vh;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:40px 0;
}

.payment-card{
    max-width:750px;
    width:100%;
    border:none;
    border-radius:28px;
    overflow:hidden;
    background:#fff;
    box-shadow:0 20px 60px rgba(0,0,0,.08);
}

.payment-header{
    background:linear-gradient(135deg,#dc3545,#ff5f6d);
    color:white;
    padding:40px;
    text-align:center;
}

.payment-header h2{
    font-weight:700;
    margin-bottom:10px;
}

.payment-header p{
    opacity:.9;
    margin-bottom:0;
}

.payment-body{
    padding:35px;
}

.status-badge{
    background:#fff3cd;
    color:#856404;
    padding:10px 18px;
    border-radius:30px;
    font-size:13px;
    font-weight:600;
}

.booking-info{
    background:#f8fafc;
    border-radius:18px;
    padding:25px;
    margin-top:25px;
    margin-bottom:25px;
}

.info-row{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:12px 0;
    border-bottom:1px solid #e9ecef;
}

.info-row:last-child{
    border-bottom:none;
}

.label{
    color:#64748b;
    font-weight:500;
}

.value{
    font-weight:600;
    color:#1e293b;
}

.total-box{
    text-align:center;
    background:#fff5f5;
    border:2px dashed #dc3545;
    border-radius:20px;
    padding:30px;
    margin-bottom:25px;
}

.total-box small{
    color:#6c757d;
}

.total-price{
    font-size:42px;
    font-weight:800;
    color:#dc3545;
    margin-top:10px;
}

.pay-btn{
    width:100%;
    border:none;
    border-radius:15px;
    padding:16px;
    font-size:18px;
    font-weight:700;
    color:white;
    background:linear-gradient(135deg,#dc3545,#ff5f6d);
    transition:.3s;
}

.pay-btn:hover{
    transform:translateY(-3px);
    box-shadow:0 10px 25px rgba(220,53,69,.25);
}

.pay-btn:disabled{
    opacity:.8;
    cursor:not-allowed;
}

.payment-note{
    text-align:center;
    color:#6c757d;
    font-size:13px;
    margin-top:15px;
}
</style>

<div class="container payment-section">

    <div class="payment-card">

        <div class="payment-header">

            <h2>💳 Pembayaran Booking</h2>

            <p>
                Selesaikan pembayaran untuk melanjutkan proses servis kendaraan Anda
            </p>

        </div>

        <div class="payment-body">

            <div class="text-center">
                <span class="status-badge">
                    Menunggu Pembayaran
                </span>
            </div>

            <div class="booking-info">

                <div class="info-row">
                    <span class="label">🚗 Kendaraan</span>
                    <span class="value">
                        {{ $booking->vehicle_name }}
                    </span>
                </div>

                <div class="info-row">
                    <span class="label">🔖 Nomor Polisi</span>
                    <span class="value">
                        {{ strtoupper($booking->plate_number) }}
                    </span>
                </div>

                <div class="info-row">
                    <span class="label">📅 Tanggal Booking</span>
                    <span class="value">
                        {{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') }}
                    </span>
                </div>

                <div class="info-row">
                    <span class="label">🔧 Status Pengerjaan</span>
                    <span class="value">
                        {{ ucfirst($booking->status) }}
                    </span>
                </div>

            </div>

            <div class="total-box">

                <small>Total Tagihan</small>

                <div class="total-price">
                    Rp {{ number_format($booking->grand_total,0,',','.') }}
                </div>

            </div>

            <button
                id="pay-button"
                class="pay-btn">

                💳 Bayar Sekarang

            </button>

            <div class="payment-note">
                Pembayaran diproses melalui Midtrans Payment Gateway
            </div>

        </div>

    </div>

</div>

<script
src="https://app.sandbox.midtrans.com/snap/snap.js"
data-client-key="{{ config('midtrans.clientKey') }}">
</script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

document.getElementById('pay-button')
.addEventListener('click', function () {

    let button = this;

    button.disabled = true;
    button.innerHTML = '⏳ Membuka Pembayaran...';

    snap.pay('{{ $snapToken }}', {

        onSuccess: function(result){

            Swal.fire({
                icon: 'success',
                title: 'Pembayaran Berhasil',
                html: `
                    <p>Pembayaran berhasil diproses.</p>
                    <small>Order ID: ${result.order_id}</small>
                `,
                confirmButtonColor: '#dc3545',
                confirmButtonText: 'Lihat Riwayat Booking',
                allowOutsideClick: false
            }).then(() => {

                window.location.href =
                "{{ route('customer.bookings') }}";

            });

        },

        onPending: function(result){

            button.disabled = false;
            button.innerHTML = '💳 Bayar Sekarang';

            Swal.fire({
                icon: 'info',
                title: 'Menunggu Pembayaran',
                text: 'Silakan selesaikan pembayaran Anda.',
                confirmButtonColor: '#ffc107'
            });

        },

        onError: function(result){

            button.disabled = false;
            button.innerHTML = '💳 Bayar Sekarang';

            Swal.fire({
                icon: 'error',
                title: 'Pembayaran Gagal',
                text: 'Terjadi kesalahan saat memproses pembayaran.',
                confirmButtonColor: '#dc3545'
            });

        },

        onClose: function(){

            button.disabled = false;
            button.innerHTML = '💳 Bayar Sekarang';

            Swal.fire({
                icon: 'warning',
                title: 'Pembayaran Dibatalkan',
                text: 'Anda menutup jendela pembayaran.',
                confirmButtonColor: '#dc3545'
            });

        }

    });

});
</script>

@endsection