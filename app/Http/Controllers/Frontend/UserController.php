<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Show user dashboard with profile and bookings.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $bookings = $user->bookings()->latest()->paginate(10);

        return view('frontend.dashboard', compact('user', 'bookings'));
    }


}

