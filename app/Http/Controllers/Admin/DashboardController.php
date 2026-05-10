<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\Booking;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_cars' => Car::count(),
            'pending_bookings' => Booking::where('status', 'pending')->count(),
            'confirmed_bookings' => Booking::where('status', 'confirmed')->count(),
            'total_bookings' => Booking::count(),
            'recent_cars' => Car::latest()->limit(5)->get(),
        ];

        $bookings = Booking::with(['car', 'user'])->latest()->paginate(10);

        return view('admin.dashboard', compact('stats', 'bookings'));
    }
}
?>

