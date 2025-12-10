<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Room;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;

class BookingController extends Controller
{
    public function uploadPayment(Request $request, Booking $booking)
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }
        $request->validate([
            'payment_receipt' => 'required|image|max:2048',
        ]);
        $path = $request->file('payment_receipt')->store('payments', 'public');
        $booking->payment_receipt = $path;
        $booking->payment_status = 'waiting_verification';
        $booking->save();
        return back()->with('success', 'Bukti pembayaran berhasil diupload. Menunggu verifikasi admin.');
    }
    public function payment(Booking $booking)
    {
        // Pastikan hanya user yang berhak bisa akses
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }
        $nights = \Carbon\Carbon::parse($booking->check_in)->diffInDays(\Carbon\Carbon::parse($booking->check_out));
        $nights = $nights > 0 ? $nights : 1;
        return view('bookings.payment', compact('booking', 'nights'));
    }

    public function create(Room $room)
    {
        return view('bookings.create', compact('room'));
    }

    public function store(Request $request, Room $room)
    {
        $request->validate([
            'check_in' => 'required|date',
            'check_out' => 'required|date|after:check_in',
            'payment_method' => 'required|in:transfer,cod',
        ]);

        // If user not logged in, redirect to login with intended
        if (!Auth::check()) {
            $request->session()->put('booking_intent', $request->only(['check_in','check_out',]));
            return Redirect::route('auth.login');
        }

        // Simple availability check: no overlapping booking for the same room
        $overlap = Booking::where('room_id', $room->id)
            ->where(function($q) use ($request) {
                $q->whereBetween('check_in', [$request->check_in, $request->check_out])
                  ->orWhereBetween('check_out', [$request->check_in, $request->check_out])
                  ->orWhere(function($q2) use ($request){
                      $q2->where('check_in', '<', $request->check_in)
                         ->where('check_out', '>', $request->check_out);
                  });
            })->exists();

        if ($overlap) {
            return back()->withErrors(['availability' => 'Kamar tidak tersedia pada tanggal tersebut. Silakan pilih tanggal lain.']);
        }

        $nights = (new \Carbon\Carbon($request->check_in))->diffInDays(new \Carbon\Carbon($request->check_out));
        $total = $nights * $room->price;

        // Promo: Diskon 30% untuk booking 3 malam atau lebih
        $discount = 0;
        if ($nights >= 3) {
            $discount = $total * 0.30; // Diskon 30%
            $total = $total - $discount;
        }

        $booking = Booking::create([
            'user_id' => Auth::id(),
            'room_id' => $room->id,
            'check_in' => $request->check_in,
            'check_out' => $request->check_out,
            'total_price' => $total,
            'status' => 'pending',
            'payment_method' => $request->payment_method,
            'payment_status' => 'pending',
        ]);

        return redirect()->route('bookings.payment', $booking)->with('success', 'Booking berhasil dibuat. Silakan lanjutkan pembayaran.');
    }

    public function myBookings()
    {
        $bookings = Booking::where('user_id', Auth::id())
            ->with('room')
            ->orderBy('created_at', 'desc')
            ->get();
        return view('bookings.my', compact('bookings'));
    }
}
