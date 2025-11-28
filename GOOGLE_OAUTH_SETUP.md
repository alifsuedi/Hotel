# Google OAuth Setup Guide

## Mode Demo (Sudah Aktif!)

Saat ini aplikasi sudah berjalan dalam **mode demo**. User bisa langsung klik tombol "Masuk dengan Google" dan sistem akan otomatis membuat akun demo tanpa perlu Google OAuth credentials.

Mode demo akan otomatis aktif selama `GOOGLE_CLIENT_ID` kosong di file `.env`.

## Cara Mendapatkan Google OAuth Credentials (untuk Production)

Ikuti langkah berikut untuk mendapatkan credentials Google OAuth yang real:

### 1. Buka Google Cloud Console
- Kunjungi: https://console.cloud.google.com/
- Login dengan akun Google Anda

### 2. Buat Project Baru
- Klik dropdown "Select a project" di bagian atas
- Klik "NEW PROJECT"
- Beri nama project, contoh: "Hotel Booking System"
- Klik "CREATE"

### 3. Enable Google+ API
- Di menu samping, pilih **APIs & Services** > **Library**
- Cari "Google+ API"
- Klik dan tekan tombol "ENABLE"

### 4. Configure OAuth Consent Screen
- Di menu samping, pilih **APIs & Services** > **OAuth consent screen**
- Pilih **External** (untuk testing)
- Klik "CREATE"
- Isi informasi:
  - **App name**: Hotel Booking System
  - **User support email**: email Anda
  - **Developer contact information**: email Anda
- Klik "SAVE AND CONTINUE"
- Di bagian Scopes, klik "SAVE AND CONTINUE" (tidak perlu tambah scope khusus)
- Di bagian Test users, tambahkan email Anda untuk testing
- Klik "SAVE AND CONTINUE"

### 5. Create OAuth Credentials
- Di menu samping, pilih **APIs & Services** > **Credentials**
- Klik tombol "+ CREATE CREDENTIALS" di bagian atas
- Pilih **OAuth client ID**
- Application type: **Web application**
- Name: "Hotel Booking Web Client"
- **Authorized JavaScript origins**:
  ```
  http://127.0.0.1:8000
  http://localhost:8000
  ```
- **Authorized redirect URIs**:
  ```
  http://127.0.0.1:8000/auth/google/callback
  http://localhost:8000/auth/google/callback
  ```
- Klik "CREATE"

### 6. Copy Credentials ke .env
Setelah credentials dibuat, Anda akan melihat popup dengan:
- **Client ID**: Copy nilai ini
- **Client Secret**: Copy nilai ini

Buka file `.env` di project Anda dan update:

```env
GOOGLE_CLIENT_ID=your-client-id-here.apps.googleusercontent.com
GOOGLE_CLIENT_SECRET=your-client-secret-here
GOOGLE_REDIRECT_URI=http://127.0.0.1:8000/auth/google/callback
```

### 7. Restart Server
Setelah mengupdate `.env`, restart server Laravel Anda:
```bash
# Stop server dengan Ctrl+C, lalu jalankan lagi
php artisan serve
```

## Testing

### Mode Demo (Default)
1. Buka http://127.0.0.1:8000/login
2. Klik tombol "Masuk dengan Google"
3. Sistem akan otomatis membuat user demo dan login

### Mode Production (Dengan Credentials)
1. Pastikan credentials sudah di-setup di `.env`
2. Buka http://127.0.0.1:8000/login
3. Klik tombol "Masuk dengan Google"
4. Akan redirect ke halaman Google
5. Pilih akun Google Anda
6. Akan redirect kembali ke aplikasi dan otomatis login

## Fitur yang Tersedia

✅ Login dengan Google (mode demo & production)
✅ Auto-create user jika belum terdaftar
✅ Sync nama dan avatar dari Google
✅ Link existing user dengan Google account
✅ Tampilan login modern dengan Google button
✅ Fallback ke email/password login

## Troubleshooting

### Error: "redirect_uri_mismatch"
- Pastikan URL di Authorized redirect URIs sama persis dengan `GOOGLE_REDIRECT_URI` di `.env`
- Cek tidak ada trailing slash (/) di akhir URL

### Error: "invalid_client"
- Periksa kembali `GOOGLE_CLIENT_ID` dan `GOOGLE_CLIENT_SECRET` di `.env`
- Pastikan tidak ada spasi atau karakter tersembunyi

### Error: "Access blocked: This app's request is invalid"
- Pastikan sudah configure OAuth consent screen
- Tambahkan email Anda sebagai test user

### Mode Demo Tidak Berfungsi
- Pastikan `GOOGLE_CLIENT_ID` di `.env` kosong atau tidak diisi
- Clear cache: `php artisan config:clear`

## Security Notes

⚠️ **Untuk Production:**
- Gunakan HTTPS (bukan HTTP)
- Update authorized origins dan redirect URIs dengan domain production
- Jangan commit file `.env` ke Git
- Simpan credentials dengan aman

## Support

Jika ada masalah, cek:
1. File `.env` sudah benar
2. Server Laravel sudah restart setelah update `.env`
3. Google Cloud Console configuration sudah lengkap
4. Browser tidak memblokir popup/redirect
