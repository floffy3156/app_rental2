@extends('frontend.layout')

@section('content')
<div class="hero inner-page" style="background-image: url('{{ asset("frontend/images/hero_1_a.jpg") }}')">
  <div class="container">
    <div class="row align-items-end">
      <div class="col-lg-5">
        <div class="intro">
          <h1><strong>Pembayaran</strong></h1>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="site-section bg-light">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        @if(session()->has('message'))
        <div class="alert alert-{{ session('alert-type') }} alert-dismissible fade show">
          {{ session('message') }}
          <button type="button" class="close" data-dismiss="alert">
            <span>&times;</span>
          </button>
        </div>
        @endif
        <div class="card p-5">
          <h3>Detail Booking</h3>
          <div class="row mb-4">
            <div class="col-md-6">
              <strong>Mobil:</strong> {{ $booking->car->nama_mobil }}<br>
              <strong>Harga:</strong> Rp {{ number_format($booking->car->price,0,',','.') }}/hari<br>
              <strong>Nama:</strong> {{ $booking->nama_lengkap }}<br>
              <strong>Alamat:</strong> {{ $booking->alamat_lengkap }}<br>
              <strong>WA:</strong> {{ $booking->nomer_wa }}
            </div>
            <div class="col-md-6">
              <strong>No KTP:</strong> {{ $booking->no_ktp }}<br>
              <strong>Jaminan:</strong> {{ $booking->jaminan }}<br>
              <strong>PBB Asli:</strong> {{ $booking->pbb_asli ? 'Ya' : 'Tidak' }}<br>
              <strong>Status:</strong> <span class="badge badge-warning">{{ ucfirst($booking->status) }}</span>
            </div>
          </div>
          <div class="alert alert-info">
            <h4>Virtual Account Number:</h4>
            <div class="text-center mb-4">
              <h2 class="font-weight-bold text-primary">{{ $booking->va_number }}</h2>
              <p>Lakukan transfer ke rekening ini melalui ATM/Banking/Mobile Banking</p>
            </div>
          </div>
          @if($booking->status == 'pending')
          <form action="{{ route('booking.pay', $booking) }}" method="post">
            @csrf
            <button type="submit" class="btn btn-success btn-block btn-lg">Sudah Membayar</button>
          </form>
          @else
          <div class="text-center">
            <h4>Status: {{ ucfirst($booking->status) }}</h4>
            <a href="{{ route('booking.kwitansi', $booking) }}" class="btn btn-success">Lihat Kwitansi</a>
            <a href="{{ route('riwayat.booking') }}" class="btn btn-primary ml-2">Lihat Riwayat</a>
            <a href="{{ route('homepage') }}" class="btn btn-info ml-2">Homepage</a>
          </div>
          @endif

          <!-- Kwitansi Section -->
          <div class="alert alert-success mt-4">
            <h4><i class="fas fa-receipt"></i> Kwitansi Booking</h4>
            <p><strong>Alamat Pengambilan:</strong><br>Jl. Sudirman No. 123, Thamrin, Jakarta Pusat 10220</p>
            <p><strong>Hubungi Admin:</strong> 0812-3456-7890</p>
            <p class="font-weight-bold">* Jika tidak dihubungi dalam 10 menit setelah pembayaran, silakan hubungi nomor admin di atas.</p>
            <hr>
            <p><small>Cetak atau screenshot halaman ini sebagai bukti booking Anda. Terima kasih!</small></p>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

