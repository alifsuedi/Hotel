<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MyHotel — Booking & Rooms</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root{
            --brand-1: #FF6B35;
            --brand-2: #F7931E;
            --brand-3: #004E89;
            --dark: #1A1A2E;
            --accent-grad: linear-gradient(135deg, #FF6B35 0%, #F7931E 50%, #FFC107 100%);
            --hero-grad: linear-gradient(135deg, rgba(255,107,53,0.95) 0%, rgba(247,147,30,0.9) 100%);
            --muted: #6c757d;
        }
        
        * { box-sizing: border-box; margin: 0; padding: 0; }
        
        body {
            font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
            background: #f5f7fa;
            overflow-x: hidden;
        }
        
        /* Navbar Modern */
        .navbar-custom {
            background: rgba(26, 26, 46, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
            padding: 1rem 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            transition: all 0.3s ease;
        }
        
        .navbar-custom.scrolled {
            padding: 0.5rem 0;
            background: rgba(26, 26, 46, 0.98);
        }
        
        .nav-brand {
            font-weight: 800;
            font-size: 1.5rem;
            background: var(--accent-grad);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        /* Hero Section Enhanced */
        .site-hero {
            background: var(--hero-grad);
            color: white;
            padding: 140px 0 80px;
            margin-bottom: 0;
            position: relative;
            overflow: hidden;
        }
        
        .site-hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="rgba(255,255,255,0.05)" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,154.7C960,171,1056,181,1152,165.3C1248,149,1344,107,1392,85.3L1440,64L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>');
            background-size: cover;
            animation: wave 15s ease-in-out infinite;
        }
        
        @keyframes wave {
            0%, 100% { transform: translateX(0); }
            50% { transform: translateX(-20px); }
        }
        
        .site-hero h1 {
            font-weight: 900;
            letter-spacing: -1px;
            font-size: 3.5rem;
            text-shadow: 2px 4px 20px rgba(0,0,0,0.2);
            animation: fadeInUp 0.8s ease;
        }
        
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .hero-sub {
            opacity: 0.95;
            font-size: 1.2rem;
            animation: fadeInUp 1s ease 0.2s both;
        }
        
        /* Search Box Modern */
        .search-box {
            background: white;
            border-radius: 50px;
            padding: 8px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.15);
            margin-top: 2rem;
            animation: fadeInUp 1.2s ease 0.4s both;
        }
        
        .search-box input {
            border: none;
            padding: 12px 20px;
            border-radius: 50px;
            outline: none;
        }
        
        .search-box .btn {
            border-radius: 50px;
            padding: 12px 35px;
            background: var(--accent-grad);
            border: none;
            font-weight: 600;
        }
        
        /* Card Room Enhanced */
        .card-room {
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(31,41,55,0.08);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            background: white;
            border: none;
            position: relative;
        }
        
        .card-room::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: var(--accent-grad);
            opacity: 0;
            transition: opacity 0.3s ease;
            z-index: 0;
        }
        
        .card-room:hover {
            transform: translateY(-12px) scale(1.02);
            box-shadow: 0 20px 50px rgba(255,107,53,0.2);
        }
        
        .card-room:hover::before {
            opacity: 0.05;
        }
        
        .card-img-top {
            height: 220px;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .card-room:hover .card-img-top {
            transform: scale(1.1);
        }
        
        .card-room .card-body {
            position: relative;
            z-index: 1;
        }
        
        /* Price Badge Enhanced */
        .price-badge {
            background: var(--accent-grad);
            color: white;
            padding: 8px 16px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 0.95rem;
            box-shadow: 0 4px 15px rgba(255,107,53,0.3);
        }
        
        /* Button Custom */
        .btn-primary.custom {
            background: var(--accent-grad);
            border: none;
            border-radius: 12px;
            padding: 10px 24px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(255,107,53,0.2);
        }
        
        .btn-primary.custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255,107,53,0.35);
        }
        
        .muted-small { color: var(--muted); font-size: 0.95rem; }
        .small-muted { color: var(--muted); font-size: 0.92rem; }
        
        /* Floating CTA */
        .floating-cta {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 999;
            animation: bounce 2s infinite;
        }
        
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        
        .floating-cta .btn {
            background: var(--accent-grad);
            border: none;
            border-radius: 50px;
            padding: 15px 30px;
            box-shadow: 0 8px 30px rgba(255,107,53,0.4);
            font-weight: 700;
            color: white;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .site-hero h1 { font-size: 2.2rem; }
            .site-hero { padding: 120px 0 60px; }
            .card-img-top { height: 180px; }
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
  <div class="container">
    <a class="navbar-brand nav-brand" href="{{ route('home') }}"><i class="bi bi-building me-2"></i>MyHotel</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMain">
      <ul class="navbar-nav me-auto ms-4">
        <li class="nav-item"><a class="nav-link text-white" href="{{ route('rooms.index') }}"><i class="bi bi-house-door me-1"></i>Kamar</a></li>
        @auth
          <li class="nav-item"><a class="nav-link text-white" href="{{ route('bookings.my') }}"><i class="bi bi-calendar-check me-1"></i>Booking Saya</a></li>
        @endauth
      </ul>
      <ul class="navbar-nav ms-auto">
        @auth
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle text-white" href="#" role="button" data-bs-toggle="dropdown">
              <i class="bi bi-person-circle me-1"></i>{{ auth()->user()->name }}
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="{{ route('home') }}"><i class="bi bi-house me-2"></i>Beranda</a></li>
              <li><a class="dropdown-item" href="{{ route('bookings.my') }}"><i class="bi bi-calendar-check me-2"></i>Booking Saya</a></li>
              <li><hr class="dropdown-divider"></li>
              <li>
                <form method="POST" action="{{ route('auth.logout') }}">
                  @csrf
                  <button class="dropdown-item"><i class="bi bi-box-arrow-right me-2"></i>Keluar</button>
                </form>
              </li>
            </ul>
          </li>
        @else
          <li class="nav-item">
            <a class="btn btn-outline-light btn-sm ms-2 px-4" style="border-radius:8px; font-weight:600; border-width:2px;" href="{{ route('auth.login') }}">
              Masuk
            </a>
          </li>
          <li class="nav-item">
            <a class="btn btn-sm ms-2 px-4" style="background:linear-gradient(135deg, #FF6B35 0%, #F7931E 100%); border:none; border-radius:8px; color:white; font-weight:600; box-shadow: 0 4px 15px rgba(255,107,53,0.3);" href="{{ route('auth.register') }}">
              Daftar
            </a>
          </li>
        @endauth
      </ul>
    </div>
  </div>
</nav>

<section class="site-hero">
  <div class="container">
    <div class="row justify-content-center text-center">
      <div class="col-lg-10">
        <h1>Temukan Kamar Impian Anda<br>dengan Harga Terbaik</h1>
        <p class="hero-sub">Pilihan 150+ kamar premium untuk berbagai kebutuhan — dari ekonomis sampai suite mewah.<br>Booking cepat, aman, dan mudah!</p>
        
        <div class="search-box row g-2 mx-auto" style="max-width: 700px;">
          <div class="col-md-4">
            <input type="date" class="form-control" placeholder="Check-in">
          </div>
          <div class="col-md-4">
            <input type="date" class="form-control" placeholder="Check-out">
          </div>
          <div class="col-md-4">
            <a href="{{ route('rooms.index') }}" class="btn btn-primary w-100">
              <i class="bi bi-search me-2"></i>Cari Kamar
            </a>
          </div>
        </div>
        
        <div class="mt-4">
          <span class="badge bg-light text-dark me-2 px-3 py-2"><i class="bi bi-shield-check me-1"></i>Pembayaran Aman</span>
          <span class="badge bg-light text-dark me-2 px-3 py-2"><i class="bi bi-clock me-1"></i>Konfirmasi Instan</span>
          <span class="badge bg-light text-dark px-3 py-2"><i class="bi bi-star-fill me-1"></i>Rating 4.8/5</span>
        </div>
      </div>
    </div>
  </div>
</section>

<div class="container mb-5" style="margin-top: 80px;">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius:12px; border-left:4px solid #28a745;">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert" style="border-radius:12px; border-left:4px solid #dc3545;">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</div>

<!-- Floating CTA - Only show on homepage -->
@if(Route::currentRouteName() === 'home' || Route::currentRouteName() === 'rooms.index')
<div class="floating-cta d-none d-lg-block">
    <a href="{{ route('rooms.index') }}" class="btn">
        <i class="bi bi-calendar-plus me-2"></i>Book Now!
    </a>
</div>
@endif

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Navbar scroll effect
window.addEventListener('scroll', function() {
    const navbar = document.querySelector('.navbar-custom');
    if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
    } else {
        navbar.classList.remove('scrolled');
    }
});
</script>
</body>
</html>
