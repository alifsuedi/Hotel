@extends('layouts.app')

@section('content')
<style>
.login-container {
    min-height: 80vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 2rem 0;
}

.login-card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.1);
    padding: 3rem;
    max-width: 480px;
    width: 100%;
}

.login-header {
    text-align: center;
    margin-bottom: 2rem;
}

.login-header h2 {
    color: #1A1A2E;
    font-weight: 700;
    margin-bottom: 0.5rem;
}

.login-header p {
    color: #6c757d;
    font-size: 0.95rem;
}

.form-floating {
    margin-bottom: 1rem;
}

.form-floating label {
    color: #6c757d;
}

.form-control {
    border: 2px solid #e9ecef;
    border-radius: 12px;
    padding: 0.75rem 1rem;
    height: 56px;
    transition: all 0.3s ease;
}

.form-control:focus {
    border-color: #FF6B35;
    box-shadow: 0 0 0 0.2rem rgba(255, 107, 53, 0.15);
}

.btn-login {
    background: linear-gradient(135deg, #FF6B35 0%, #F7931E 100%);
    border: none;
    border-radius: 12px;
    color: white;
    padding: 0.875rem;
    font-weight: 600;
    width: 100%;
    transition: transform 0.2s, box-shadow 0.2s;
    margin-top: 0.5rem;
}

.btn-login:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(255, 107, 53, 0.3);
    color: white;
}

.divider {
    display: flex;
    align-items: center;
    text-align: center;
    margin: 1.5rem 0;
    color: #6c757d;
}

.divider::before,
.divider::after {
    content: '';
    flex: 1;
    border-bottom: 1px solid #e9ecef;
}

.divider span {
    padding: 0 1rem;
    font-size: 0.875rem;
}

.btn-google {
    border: 2px solid #e9ecef;
    border-radius: 12px;
    padding: 0.875rem;
    font-weight: 600;
    width: 100%;
    background: white;
    color: #1A1A2E;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.75rem;
    transition: all 0.3s ease;
}

.btn-google:hover {
    background: #f8f9fa;
    border-color: #FF6B35;
    color: #FF6B35;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.btn-google img {
    width: 20px;
    height: 20px;
}

.register-link {
    text-align: center;
    margin-top: 1.5rem;
    color: #6c757d;
}

.register-link a {
    color: #FF6B35;
    font-weight: 600;
    text-decoration: none;
}

.register-link a:hover {
    text-decoration: underline;
}

.alert {
    border-radius: 12px;
    border: none;
    margin-bottom: 1.5rem;
}

.remember-me {
    margin: 1rem 0;
}

.remember-me input[type="checkbox"] {
    width: 18px;
    height: 18px;
    border-radius: 4px;
    margin-right: 0.5rem;
}

.forgot-password {
    font-size: 0.875rem;
    color: #FF6B35;
    text-decoration: none;
    float: right;
}

.forgot-password:hover {
    text-decoration: underline;
}
</style>

<div class="login-container">
    <div class="login-card">
        <div class="login-header">
            <h2>Selamat Datang Kembali!</h2>
            <p>Masuk ke akun Anda untuk melanjutkan</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle me-2"></i>
                @foreach($errors->all() as $error)
                    {{ $error }}
                @endforeach
            </div>
        @endif

        <!-- Google Login Button -->
        <a href="{{ route('google.login') }}" class="btn btn-google">
            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M19.8055 10.2292C19.8055 9.55156 19.7499 8.86719 19.6319 8.19531H10.2002V12.0492H15.6014C15.3775 13.2911 14.6692 14.3898 13.6346 15.0875V17.5867H16.8605C18.7171 15.8449 19.8055 13.2711 19.8055 10.2292Z" fill="#4285F4"/>
                <path d="M10.2002 20.0008C12.9515 20.0008 15.2705 19.1052 16.8642 17.5867L13.6384 15.0875C12.7598 15.6972 11.6239 16.0429 10.2039 16.0429C7.54292 16.0429 5.28656 14.2828 4.50516 11.917H1.17969V14.4927C2.81094 17.7594 6.34922 20.0008 10.2002 20.0008Z" fill="#34A853"/>
                <path d="M4.50154 11.917C4.0537 10.6751 4.0537 9.32891 4.50154 8.08703V5.51172H1.17969C-0.393906 8.64297 -0.393906 12.3617 1.17969 15.493L4.50154 11.917Z" fill="#FBBC04"/>
                <path d="M10.2002 3.95781C11.6983 3.93594 13.1408 4.47188 14.2394 5.47031L17.0816 2.60156C15.1817 0.791406 12.7291 -0.197656 10.2002 -0.174219C6.34922 -0.174219 2.81094 2.06719 1.17969 5.51172L4.50154 8.08703C5.27922 5.71484 7.53922 3.95781 10.2002 3.95781Z" fill="#EA4335"/>
            </svg>
            Masuk dengan Google
        </a>

        <div class="divider">
            <span>atau masuk dengan email</span>
        </div>

        <form method="POST" action="{{ route('auth.login') }}">
            @csrf
            
            <div class="form-floating">
                <input type="email" name="email" class="form-control" id="floatingEmail" placeholder="nama@contoh.com" value="{{ old('email') }}" required>
                <label for="floatingEmail">
                    <i class="bi bi-envelope me-2"></i>Email
                </label>
            </div>

            <div class="form-floating">
                <input type="password" name="password" class="form-control" id="floatingPassword" placeholder="Password" required>
                <label for="floatingPassword">
                    <i class="bi bi-lock me-2"></i>Password
                </label>
            </div>

            <div class="remember-me d-flex align-items-center justify-content-between">
                <label class="d-flex align-items-center" style="cursor: pointer;">
                    <input type="checkbox" name="remember" value="1">
                    <span class="ms-2">Ingat saya</span>
                </label>
                <a href="#" class="forgot-password">Lupa password?</a>
            </div>

            <button type="submit" class="btn btn-login">
                <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
            </button>
        </form>

        <div class="register-link">
            Belum punya akun? <a href="{{ route('auth.register') }}">Daftar sekarang</a>
        </div>
    </div>
</div>
@endsection
