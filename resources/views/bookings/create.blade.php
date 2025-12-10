@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <!-- Progress Steps -->
        <div class="mb-4">
            <div class="d-flex justify-content-between align-items-center">
                <div class="text-center flex-fill">
                    <div class="mb-2">
                        <span class="badge" style="width: 40px; height: 40px; border-radius: 50%; background: var(--accent-grad); display: inline-flex; align-items: center; justify-content: center; font-size: 1.1rem;">
                            <i class="bi bi-check"></i>
                        </span>
                    </div>
                    <small class="fw-semibold">Pilih Kamar</small>
                </div>
                <div style="flex: 1; height: 2px; background: var(--accent-grad);"></div>
                <div class="text-center flex-fill">
                    <div class="mb-2">
                        <span class="badge" style="width: 40px; height: 40px; border-radius: 50%; background: var(--accent-grad); display: inline-flex; align-items: center; justify-content: center; font-size: 1.1rem;">2</span>
                    </div>
                    <small class="fw-semibold text-primary">Detail Booking</small>
                </div>
                <div style="flex: 1; height: 2px; background: #dee2e6;"></div>
                <div class="text-center flex-fill">
                    <div class="mb-2">
                        <span class="badge bg-secondary" style="width: 40px; height: 40px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 1.1rem;">3</span>
                    </div>
                    <small class="text-muted">Pembayaran</small>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-7">
                <div class="card card-room p-4 mb-4">
                    <h4 class="fw-bold mb-4"><i class="bi bi-calendar-check me-2" style="color: var(--brand-1);"></i>Detail Booking</h4>
                    
                    <form method="POST" action="{{ route('bookings.store', $room) }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-credit-card me-1"></i>Metode Pembayaran
                            </label>
                            <select name="payment_method" class="form-control form-control-lg" required style="border-radius: 12px;">
                                <option value="transfer" {{ old('payment_method') == 'transfer' ? 'selected' : '' }}>Transfer Bank</option>
                                <option value="cod" {{ old('payment_method') == 'cod' ? 'selected' : '' }}>Bayar di Tempat</option>
                            </select>
                        </div>
                        
                        <!-- Room Info -->
                        <div class="alert" style="background: #f8f9fa; border: none; border-radius: 12px; border-left: 4px solid var(--brand-1);">
                            <div class="d-flex">
                                @php $img = $room->image ?? 'https://source.unsplash.com/200x150/?hotel,room,' . $room->id; @endphp
                                <img src="{{ $img }}" style="width: 80px; height: 80px; border-radius: 10px; object-fit: cover;" alt="{{ $room->title }}">
                                <div class="ms-3">
                                    <h6 class="fw-bold mb-1">{{ $room->title }}</h6>
                                    <p class="small text-muted mb-1"><i class="bi bi-people-fill me-1"></i>{{ $room->capacity }} Tamu</p>
                                    <div class="price-badge" style="font-size: 0.9rem; padding: 4px 10px;">Rp {{ number_format($room->price,0,',','.') }}/malam</div>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    <i class="bi bi-calendar-event me-1"></i>Tanggal Check-in
                                </label>
                                <input type="date" name="check_in" class="form-control form-control-lg" required value="{{ session('booking_intent.check_in', old('check_in')) }}" style="border-radius: 12px;" min="{{ date('Y-m-d') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    <i class="bi bi-calendar-event me-1"></i>Tanggal Check-out
                                </label>
                                <input type="date" name="check_out" class="form-control form-control-lg" required value="{{ session('booking_intent.check_out', old('check_out')) }}" style="border-radius: 12px;" min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                            </div>
                        </div>

                        <div class="alert alert-info" style="border: none; border-radius: 12px; background: #E3F2FD;">
                            <div class="d-flex align-items-start">
                                <i class="bi bi-info-circle-fill me-2 mt-1"></i>
                                <div class="small">
                                    <strong>Informasi Penting:</strong><br>
                                    • Check-in: 14:00 WIB<br>
                                    • Check-out: 12:00 WIB<br>
                                    • Pembatalan gratis hingga 24 jam sebelum check-in
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-2 mt-4">
                            <a href="{{ route('rooms.show', $room) }}" class="btn btn-outline-secondary flex-fill" style="border-radius: 12px;">
                                <i class="bi bi-arrow-left me-2"></i>Kembali
                            </a>
                            <button type="submit" class="btn btn-primary custom flex-fill" style="border-radius: 12px;">
                                Lanjut ke Pembayaran<i class="bi bi-arrow-right ms-2"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-md-5">
                <!-- Price Summary -->
                <div class="card sticky-top" style="top: 100px; border-radius: 16px; border: none; box-shadow: 0 8px 25px rgba(0,0,0,0.08);">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3">Ringkasan Harga</h5>
                        
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Harga per malam</span>
                                <span>Rp {{ number_format($room->price,0,',','.') }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Jumlah malam</span>
                                <span id="nights">1 malam</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2" id="subtotal-row">
                                <span class="text-muted">Subtotal</span>
                                <span id="subtotal">Rp {{ number_format($room->price,0,',','.') }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2" id="discount-row" style="display: none;">
                                <span class="text-success"><i class="bi bi-gift-fill me-1"></i>Diskon Promo (30%)</span>
                                <span class="text-success fw-bold" id="discount">- Rp 0</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Biaya layanan</span>
                                <span class="text-success">Gratis</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between">
                                <span class="fw-bold">Total Pembayaran</span>
                                <span class="fw-bold fs-5" id="total-price" style="color: var(--brand-1);">Rp {{ number_format($room->price,0,',','.') }}</span>
                            </div>
                        </div>

                        <!-- Promo Alert -->
                        <div class="alert alert-warning" id="promo-info" style="display: none; border: none; border-radius: 10px; background: linear-gradient(135deg, #FF6B35 0%, #F7931E 100%); color: white;">
                            <small class="d-flex align-items-center">
                                <i class="bi bi-gift-fill me-2"></i>
                                <span><strong>Promo Aktif!</strong> Anda hemat 30% untuk booking 3 malam atau lebih</span>
                            </small>
                        </div>

                        <div class="alert alert-success" style="border: none; border-radius: 10px; background: #E8F5E9;">
                            <small class="d-flex align-items-center">
                                <i class="bi bi-shield-check-fill me-2"></i>
                                <span>Harga sudah termasuk pajak & biaya</span>
                            </small>
                        </div>

                        <hr>

                        <h6 class="fw-bold mb-2">Kenapa Booking di MyHotel?</h6>
                        <ul class="small text-muted ps-3 mb-0">
                            <li class="mb-1">✓ Harga terbaik dijamin</li>
                            <li class="mb-1">✓ Pembatalan fleksibel</li>
                            <li class="mb-1">✓ Konfirmasi instan</li>
                            <li>✓ Customer support 24/7</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const checkin = document.querySelector('input[name="check_in"]');
    const checkout = document.querySelector('input[name="check_out"]');
    const pricePerNight = {{ $room->price }};
    
    function updateNights() {
        if (checkin.value && checkout.value) {
            const start = new Date(checkin.value);
            const end = new Date(checkout.value);
            const nights = Math.ceil((end - start) / (1000 * 60 * 60 * 24));
            
            if (nights > 0) {
                document.getElementById('nights').textContent = nights + ' malam';
                
                const subtotal = nights * pricePerNight;
                document.getElementById('subtotal').textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
                
                // Promo: Diskon 30% untuk 3 malam atau lebih
                if (nights >= 3) {
                    const discount = subtotal * 0.30;
                    const total = subtotal - discount;
                    
                    document.getElementById('discount-row').style.display = 'flex';
                    document.getElementById('discount').textContent = '- Rp ' + discount.toLocaleString('id-ID');
                    document.getElementById('total-price').textContent = 'Rp ' + total.toLocaleString('id-ID');
                    document.getElementById('promo-info').style.display = 'block';
                } else {
                    document.getElementById('discount-row').style.display = 'none';
                    document.getElementById('total-price').textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
                    document.getElementById('promo-info').style.display = 'none';
                }
            }
        }
    }
    
    checkin?.addEventListener('change', updateNights);
    checkout?.addEventListener('change', updateNights);
});
</script>
@endsection
