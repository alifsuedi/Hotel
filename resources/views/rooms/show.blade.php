@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-lg-8 mb-4">
        <div class="card card-room" style="border-radius: 20px; overflow: hidden;">
            @php $img = $room->image ?? 'https://source.unsplash.com/1200x700/?hotel,luxury,room,' . $room->id; @endphp
            
            <!-- Image Gallery -->
            <div style="position: relative;">
                <img src="{{ $img }}" class="w-100" style="height: 450px; object-fit: cover;" alt="{{ $room->title }}">
                <div style="position: absolute; top: 20px; left: 20px;">
                    <span class="badge" style="background: rgba(255,107,53,0.95); color: white; font-weight: 700; padding: 10px 16px; border-radius: 10px; font-size: 1rem;">
                        <i class="bi bi-star-fill me-1"></i> 4.8 (125 reviews)
                    </span>
                </div>
                <div style="position: absolute; bottom: 20px; right: 20px;">
                    <button class="btn" style="background: rgba(255,255,255,0.95); border-radius: 12px; padding: 10px 20px; font-weight: 600;">
                        <i class="bi bi-images me-2"></i>Lihat Semua Foto
                    </button>
                </div>
            </div>
            
            <div class="card-body p-4">
                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h2 class="fw-bold mb-2">{{ $room->title }}</h2>
                            <p class="text-muted mb-0">
                                <i class="bi bi-geo-alt-fill me-1"></i>Jl. Sudirman No. 123, Jakarta Pusat
                                <span class="mx-2">•</span>
                                <i class="bi bi-people-fill me-1"></i>{{ $room->capacity }} Tamu
                            </p>
                        </div>
                        <button class="btn btn-outline-danger" style="border-radius: 12px;">
                            <i class="bi bi-heart"></i>
                        </button>
                    </div>
                </div>

                <!-- Features -->
                <div class="mb-4 pb-4" style="border-bottom: 1px solid #eee;">
                    <h5 class="fw-bold mb-3">Fasilitas Kamar</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center">
                                <div class="me-3" style="width: 40px; height: 40px; background: #FFF3E0; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                                    <i class="bi bi-wifi text-warning fs-5"></i>
                                </div>
                                <div>
                                    <div class="fw-semibold">Wi-Fi Gratis</div>
                                    <small class="text-muted">Kecepatan tinggi</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center">
                                <div class="me-3" style="width: 40px; height: 40px; background: #E3F2FD; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                                    <i class="bi bi-snow text-primary fs-5"></i>
                                </div>
                                <div>
                                    <div class="fw-semibold">AC</div>
                                    <small class="text-muted">Suhu dapat diatur</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center">
                                <div class="me-3" style="width: 40px; height: 40px; background: #F3E5F5; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                                    <i class="bi bi-tv text-purple fs-5"></i>
                                </div>
                                <div>
                                    <div class="fw-semibold">TV LED</div>
                                    <small class="text-muted">Cable & streaming</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center">
                                <div class="me-3" style="width: 40px; height: 40px; background: #E8F5E9; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                                    <i class="bi bi-cup-hot text-success fs-5"></i>
                                </div>
                                <div>
                                    <div class="fw-semibold">Breakfast</div>
                                    <small class="text-muted">Included</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Description -->
                <div class="mb-4">
                    <h5 class="fw-bold mb-3">Tentang Kamar</h5>
                    <p class="text-muted" style="line-height: 1.8;">{{ $room->description }}</p>
                    <p class="text-muted mb-0" style="line-height: 1.8;">
                        Nikmati kenyamanan maksimal dengan tempat tidur premium, kamar mandi modern dengan air panas, 
                        dan pemandangan kota yang menakjubkan. Sempurna untuk bisnis maupun liburan keluarga.
                    </p>
                </div>

                <!-- Policies -->
                <div class="alert" style="background: #FFF3E0; border: none; border-radius: 12px;">
                    <h6 class="fw-bold mb-2"><i class="bi bi-info-circle me-2"></i>Kebijakan Hotel</h6>
                    <ul class="mb-0 small">
                        <li>Check-in: 14:00 | Check-out: 12:00</li>
                        <li>Pembatalan gratis hingga 24 jam sebelum check-in</li>
                        <li>Dilarang merokok di dalam kamar</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <!-- Booking Card -->
        <div class="card sticky-top" style="top: 100px; border-radius: 20px; box-shadow: 0 10px 40px rgba(0,0,0,0.1); border: none;">
            <div class="card-body p-4">
                <div class="mb-3">
                    <div class="d-flex align-items-baseline">
                        <div class="price-badge me-2" style="font-size: 1.3rem; padding: 10px 16px;">
                            Rp {{ number_format($room->price,0,',','.') }}
                        </div>
                        <span class="text-muted">/ malam</span>
                    </div>
                    <div class="small text-success mt-1">
                        <i class="bi bi-check-circle-fill me-1"></i>Harga sudah termasuk pajak
                    </div>
                </div>

                <div style="background: #f8f9fa; padding: 20px; border-radius: 12px; margin-bottom: 20px;">
                    <div class="row g-2">
                        <div class="col-6">
                            <label class="small text-muted mb-1">Check-in</label>
                            <input type="date" class="form-control" style="border-radius: 8px;">
                        </div>
                        <div class="col-6">
                            <label class="small text-muted mb-1">Check-out</label>
                            <input type="date" class="form-control" style="border-radius: 8px;">
                        </div>
                        <div class="col-12">
                            <label class="small text-muted mb-1">Jumlah Tamu</label>
                            <select class="form-select" style="border-radius: 8px;">
                                @for($i = 1; $i <= $room->capacity; $i++)
                                    <option>{{ $i }} Tamu</option>
                                @endfor
                            </select>
                        </div>
                    </div>
                </div>

                <a href="{{ route('bookings.create', $room) }}" class="btn btn-primary custom btn-lg w-100 mb-3">
                    <i class="bi bi-calendar-check-fill me-2"></i>Pesan Sekarang
                </a>

                <div class="text-center small text-muted">
                    <i class="bi bi-shield-check me-1"></i>Pembayaran aman & terenkripsi
                </div>

                <hr class="my-3">

                <div class="small">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Rp {{ number_format($room->price,0,',','.') }} x 1 malam</span>
                        <span>Rp {{ number_format($room->price,0,',','.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Biaya layanan</span>
                        <span>Rp 0</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between fw-bold">
                        <span>Total</span>
                        <span>Rp {{ number_format($room->price,0,',','.') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Info -->
        <div class="card mt-4" style="border-radius: 16px; border: none; background: #f8f9fa;">
            <div class="card-body p-4 text-center">
                <i class="bi bi-headset fs-1 mb-3" style="color: var(--brand-1);"></i>
                <h6 class="fw-bold mb-2">Butuh Bantuan?</h6>
                <p class="small text-muted mb-3">Tim kami siap membantu Anda</p>
                <a href="#" class="btn btn-outline-primary btn-sm" style="border-radius: 10px;">
                    <i class="bi bi-telephone-fill me-2"></i>Hubungi Kami
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
