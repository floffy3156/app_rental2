@extends('frontend.layout')

@section('content')
<div class="hero inner-page" style="background-image: url('{{ asset("frontend/images/hero_1_a.jpg") }}')">
  <div class="container">
    <div class="row align-items-end">
      <div class="col-lg-5">
        <div class="intro">
          <h1><strong>Riwayat Booking</strong></h1>
          <div class="custom-breadcrumbs">
            <a href="{{ route('homepage') }}">Home</a> <span class="mx-2">/</span>
            <strong>Riwayat Booking</strong>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="site-section bg-light">
  <div class="container">
    <div class="row">
      <div class="col-lg-12">
        <h2 class="section-heading mb-5"><strong>Riwayat Booking Saya</strong></h2>
        @if($bookings->count() > 0)
        @foreach($bookings as $booking)
        <div class="card mb-4">
          <div class="card-body">
            <div class="row">
              <div class="col-md-3">
                <img src="{{ Storage::url($booking->car->image) }}" class="img-fluid" alt="{{ $booking->car->nama_mobil }}">
              </div>
              <div class="col-md-9">
                <h5>{{ $booking->car->nama_mobil }}</h5>
                <p><strong>Harga:</strong> Rp {{ number_format($booking->car->price,0,',','.') }}/hari</p>
                <p><strong>VA:</strong> {{ $booking->va_number }}</p>
                <p><strong>Tgl Booking:</strong> {{ $booking->created_at->format('d/m/Y H:i') }}</p>
                <p><strong>Status:</strong> 
                  @switch($booking->status)
                    @case('pending') <span class="badge badge-warning">Pending</span> @break
                    @case('paid') <span class="badge badge-info">Paid</span> @break
                    @case('confirmed') <span class="badge badge-success">Confirmed</span> @break
                    @case('cancelled') <span class="badge badge-danger">Cancelled</span> @break
                  @endswitch
                </p>
                @if($booking->status == 'pending')
                <a href="{{ route('booking.pembayaran', $booking) }}" class="btn btn-primary btn-sm">Bayar Sekarang</a>
                @endif
              </div>
            </div>
          </div>
        </div>
        @endforeach
        {{ $bookings->links() }}
        @else
        <div class="text-center py-5">
          <h4>Belum ada riwayat booking</h4>
          <a href="{{ route('car.index') }}" class="btn btn-primary">Cari Mobil</a>
        </div>
        @endif
      </div>
    </div>
  </div>
</div>
@endsection

