<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Car;
use App\Models\Booking;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\BookingRequest;

class CarController extends Controller
{
    public function index(Request $request)
    {
        $cars = Car::where('status',1);
        
        if($request->category_id && $request->penumpang){
            $cars = $cars->Where('type_id',$request->category_id)->Where('penumpang','>=',$request->penumpang);
        }
        
        $cars = $cars->get();
        return view('frontend.car.index', compact('cars'));
    }

    public function show(Car $car)
    {
        return view('frontend.car.show', compact('car'));
    }

public function store(BookingRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = auth()->check() ? auth()->id() : null;
        $data['status'] = 'pending';
        $data['va_number'] = 'VA' . str_pad(rand(1,999999), 6, '0', STR_PAD_LEFT);

        $booking = Booking::create($data);

        return redirect()->route('booking.pembayaran', $booking->id)->with([
            'message' => 'Booking berhasil dibuat. Lakukan pembayaran via VA lalu klik Sudah Membayar untuk kwitansi.',
            'alert-type' => 'success'
        ]);
    }
}
