@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card p-4">
            <h4 class="fw-bold mb-4">Pembayaran Booking #{{ $booking->id }}</h4>
            <div class="mb-3">
                <strong>Kamar:</strong> {{ $booking->room->title }}<br>
                <strong>Check-in:</strong> {{ $booking->check_in }}<br>
                <strong>Check-out:</strong> {{ $booking->check_out }}<br>
                <strong>Jumlah malam:</strong> {{ $nights }} malam<br>
                @if($nights >= 3)
                    <div class="alert alert-success mt-2 mb-2" style="border-radius: 8px;">
                        <i class="bi bi-gift-fill me-2"></i><strong>Promo Aktif!</strong> Anda hemat 30% (Rp {{ number_format(($nights * $booking->room->price * 0.30), 0, ',', '.') }})
                    </div>
                @endif
                <strong>Total:</strong> Rp {{ number_format($booking->total_price,0,',','.') }}<br>
                <strong>Metode:</strong> {{ ucfirst($booking->payment_method) }}
            </div>
            @if($booking->payment_method === 'transfer')
                <div class="alert alert-info">
                    Silakan transfer ke rekening berikut:<br>
                    <strong>Bank BCA</strong> 1234567890 a.n. Hotel Demo<br>
                    Setelah transfer, upload bukti pembayaran di bawah ini.
                </div>
                <form method="POST" action="{{ route('bookings.payment.upload', $booking) }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Upload Bukti Pembayaran</label>
                        <input type="file" name="payment_receipt" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-success">Kirim Bukti</button>
                </form>
                @if($booking->payment_receipt)
                    <div class="mt-3">
                        <strong>Bukti pembayaran:</strong><br>
                        <img src="{{ asset('storage/' . $booking->payment_receipt) }}" style="max-width: 300px; border-radius: 8px;">
                    </div>
                @endif
            @else
                <div class="alert alert-success">
                    Silakan lakukan pembayaran di tempat saat check-in.
                </div>
            @endif
            <button type="submit" class="btn btn-primary custom flex-fill" style="border-radius: 12px; position: relative; z-index: 10; pointer-events: auto;">
                Lanjut ke Pembayaran<i class="bi bi-arrow-right ms-2"></i>
            </button>
        </div>
    </div>
</div>
@endsection

<?php
$nights = \Carbon\Carbon::parse($booking->check_in)->diffInDays(\Carbon\Carbon::parse($booking->check_out));
$nights++;
$total = $nights * $room->price;
?>
