@extends('layouts.app')

@section('content')
<!-- Promo Banner -->
<div class="alert alert-dismissible fade show mb-4" style="background: linear-gradient(135deg, #FF6B35 0%, #F7931E 100%); border: none; border-radius: 16px; color: white;">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h5 class="mb-1"><i class="bi bi-gift-fill me-2"></i><strong>Promo Spesial Hari Ini!</strong></h5>
            <p class="mb-0">Dapatkan diskon hingga 30% untuk booking 3 malam atau lebih. Buruan sebelum kehabisan!</p>
        </div>
        <div class="col-md-4 text-md-end mt-2 mt-md-0">
            <a href="#" class="btn btn-light btn-sm fw-bold">Lihat Promo</a>
        </div>
    </div>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
</div>

<!-- Filter Section -->
<div class="card mb-4" style="border-radius: 16px; border: none; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
    <div class="card-body p-4">
        <div class="row g-3 align-items-center">
            <div class="col-md-3">
                <label class="form-label fw-bold"><i class="bi bi-funnel me-2"></i>Filter Harga</label>
                <select class="form-select" style="border-radius: 10px;">
                    <option>Semua Harga</option>
                    <option>< Rp 300.000</option>
                    <option>Rp 300.000 - 600.000</option>
                    <option>> Rp 600.000</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold"><i class="bi bi-people me-2"></i>Kapasitas</label>
                <select class="form-select" style="border-radius: 10px;">
                    <option>Semua</option>
                    <option>1 Orang</option>
                    <option>2 Orang</option>
                    <option>3-4 Orang</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold"><i class="bi bi-sort-down me-2"></i>Urutkan</label>
                <select class="form-select" style="border-radius: 10px;">
                    <option>Harga Terendah</option>
                    <option>Harga Tertinggi</option>
                    <option>Rating Tertinggi</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">&nbsp;</label>
                <button class="btn btn-primary custom w-100"><i class="bi bi-search me-2"></i>Terapkan Filter</button>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="mb-1 fw-bold">Kamar Tersedia</h2>
                <p class="text-muted mb-0">Menampilkan {{ $rooms->count() }} kamar terbaik untuk Anda</p>
            </div>
            <div class="d-none d-md-block">
                <div class="btn-group" role="group">
                    <button class="btn btn-outline-secondary active"><i class="bi bi-grid-3x3-gap"></i></button>
                    <button class="btn btn-outline-secondary"><i class="bi bi-list-ul"></i></button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    @foreach($rooms as $index => $room)
    <div class="col-lg-4 col-md-6 mb-4" style="animation: fadeInUp 0.6s ease {{ $index * 0.1 }}s both;">
        <div class="card card-room h-100">
            @php $img = $room->image ?? 'https://source.unsplash.com/800x600/?hotel,luxury,room,' . $room->id; @endphp
            <div style="position: relative; overflow: hidden;">
                <img src="{{ $img }}" class="card-img-top" alt="{{ $room->title }}">
                <div style="position: absolute; top: 15px; left: 15px;">
                    <span class="badge" style="background: rgba(255,255,255,0.95); color: #FF6B35; font-weight: 700; padding: 8px 12px; border-radius: 8px;">
                        <i class="bi bi-star-fill"></i> 4.8
                    </span>
                </div>
                <div style="position: absolute; top: 15px; right: 15px;">
                    <button class="btn btn-sm" style="background: rgba(255,255,255,0.95); border-radius: 50%; width: 40px; height: 40px; padding: 0;">
                        <i class="bi bi-heart" style="color: #FF6B35;"></i>
                    </button>
                </div>
            </div>
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h5 class="card-title mb-1 fw-bold">{{ $room->title }}</h5>
                        <div class="small-muted"><i class="bi bi-geo-alt me-1"></i>Jakarta Pusat</div>
                    </div>
                    <div class="price-badge">Rp {{ number_format($room->price,0,',','.') }}</div>
                </div>
                <p class="small-muted mb-3">{{ Str::limit($room->description, 90) }}</p>
                <div class="d-flex justify-content-between align-items-center">
                    <div class="meta-row">
                        <i class="bi bi-people-fill text-muted me-1"></i>
                        <span>{{ $room->capacity }} orang</span>
                        <span class="mx-2">•</span>
                        <i class="bi bi-wifi text-muted me-1"></i>
                        <span>Wi-Fi</span>
                    </div>
                </div>
                <div class="mt-3 pt-3" style="border-top: 1px solid #eee;">
                    <a href="{{ route('rooms.show', $room) }}" class="btn btn-primary custom w-100">
                        <i class="bi bi-calendar-check me-2"></i>Lihat Detail & Pesan
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- Why Choose Us Section -->
<div class="row mt-5 mb-4">
    <div class="col-12">
        <div class="card" style="background: linear-gradient(135deg, #004E89 0%, #1A1A2E 100%); border: none; border-radius: 20px; color: white; padding: 40px;">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h3 class="fw-bold mb-3">Mengapa Pilih MyHotel?</h3>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <i class="bi bi-shield-check fs-2 mb-2"></i>
                            <h6 class="fw-bold">Pembayaran Aman</h6>
                            <p class="mb-0 opacity-75">Transaksi terenkripsi & terpercaya</p>
                        </div>
                        <div class="col-md-4 mb-3">
                            <i class="bi bi-clock-history fs-2 mb-2"></i>
                            <h6 class="fw-bold">Booking Instan</h6>
                            <p class="mb-0 opacity-75">Konfirmasi langsung tanpa tunggu</p>
                        </div>
                        <div class="col-md-4 mb-3">
                            <i class="bi bi-headset fs-2 mb-2"></i>
                            <h6 class="fw-bold">Support 24/7</h6>
                            <p class="mb-0 opacity-75">Tim siap membantu kapan saja</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 text-center">
                    <div class="p-4">
                        <div class="fs-1 fw-bold mb-2">5000+</div>
                        <p class="mb-0">Tamu Puas</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
