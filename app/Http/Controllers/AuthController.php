<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);

        $request->session()->regenerate();

        // If we had a pending booking intent, continue
        if ($request->session()->has('booking_intent') && $request->session()->has('room_id')) {
            $roomId = $request->session()->get('room_id');
            return redirect()->route('bookings.create', ['room' => $roomId])->with('success', 'Registrasi berhasil! Silakan lanjutkan booking Anda.');
        }

        return redirect()->route('rooms.index')->with('success', 'Registrasi berhasil! Selamat datang di MyHotel.');
    }

    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->has('remember'))) {
            $request->session()->regenerate();
            // Jika ada booking_intent, redirect ke halaman booking kamar yang dipilih
            if ($request->session()->has('booking_intent') && $request->session()->has('room_id')) {
                $roomId = $request->session()->get('room_id');
                return redirect()->route('bookings.create', ['room' => $roomId]);
            }
            return redirect()->intended('/');
        }

        return back()->withErrors(['email' => 'Email atau password salah'])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    // Google OAuth Methods
    public function redirectToGoogle()
    {
        // Mode demo: jika tidak ada credentials, langsung ke callback
        if (empty(config('services.google.client_id'))) {
            return redirect()->route('google.callback.demo');
        }

        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
            
            $user = User::where('email', $googleUser->email)->first();

            if (!$user) {
                $user = User::create([
                    'name' => $googleUser->name,
                    'email' => $googleUser->email,
                    'password' => Hash::make(Str::random(24)),
                    'google_id' => $googleUser->id,
                    'avatar' => $googleUser->avatar,
                ]);
            } else {
                // Update Google ID dan avatar jika belum ada
                if (!$user->google_id) {
                    $user->update([
                        'google_id' => $googleUser->id,
                        'avatar' => $googleUser->avatar,
                    ]);
                }
            }

            Auth::login($user);

            return redirect('/')->with('success', 'Login dengan Google berhasil!');
        } catch (\Exception $e) {
            return redirect('/login')->with('error', 'Login dengan Google gagal. Silakan coba lagi.');
        }
    }

    // Demo callback untuk mode tanpa credentials
    public function handleGoogleCallbackDemo()
    {
        // Generate demo user
        $demoEmail = 'demo' . time() . '@gmail.com';
        $demoName = 'Demo User ' . rand(100, 999);

        $user = User::create([
            'name' => $demoName,
            'email' => $demoEmail,
            'password' => Hash::make(Str::random(24)),
            'google_id' => 'demo_' . time(),
            'avatar' => 'https://ui-avatars.com/api/?name=' . urlencode($demoName) . '&background=FF6B35&color=fff',
        ]);

        Auth::login($user);

        return redirect('/')->with('success', 'Login demo dengan Google berhasil! (Mode Demo - tanpa Google OAuth credentials)');
    }
}
