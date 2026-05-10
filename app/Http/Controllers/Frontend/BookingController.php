<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Booking;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class BookingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $bookings = Booking::where('user_id', auth()->id())->with('car')->latest()->paginate(10);
        return view('frontend.bookings.index', compact('bookings'));
    }

    public function payment(Booking $booking)
    {
        if ($booking->user_id != auth()->id()) {
            abort(403);
        }
        return view('frontend.booking.payment', compact('booking'));
    }

    public function pay(Request $request, Booking $booking)
    {
        if ($booking->user_id != auth()->id()) {
            abort(403);
        }
        $booking->update(['status' => 'paid']);
        return redirect()->route('booking.kwitansi', $booking->id)->with([
            'message' => 'Pembayaran berhasil dikonfirmasi! Ini kwitansi Anda.',
            'alert-type' => 'success'
        ]);
    }

    public function kwitansi(Booking $booking)
    {
        if ($booking->user_id != auth()->id()) {
            abort(403);
        }
        return view('frontend.booking.kwitansi', compact('booking'));
    }
}

