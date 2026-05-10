@extends('frontend.layout')

@section('content')
<div class="hero inner-page" style="background-image: url('{{ asset("frontend/images/hero_1_a.jpg") }}')">
  <div class="container">
    <div class="row align-items-end">
      <div class="col-lg-5">
        <div class="intro">
          <h1><strong>Dashboard Saya - {{ $user->name }}</strong></h1>
          <div class="custom-breadcrumbs">
            <a href="{{ route('homepage') }}">Home</a> <span class="mx-2">/</span>
            <strong>Dashboard</strong>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="site-section site-section-sm bg-light">
  <div class="container">
    
    {{-- Profile Card --}}
    <div class="row mb-5">
      <div class="col-lg-8">
        <div class="card">
          <div class="card-header">
            <h3 class="h5 mb-0"><i class="flaticon-user-1 mr-2"></i>Informasi Profil</h3>
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-md-6">
                <strong>Nama:</strong> {{ $user->name }}<br>
                <strong>Email:</strong> {{ $user->email }}
              </div>
              <div class="col-md-6 text-right">
                <a href="#editProfile" class="btn btn-primary btn-sm" data-toggle="modal">Edit Profil</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    {{-- Bookings History --}}
    <div class="row">
      <div class="col-lg-12">
        <div class="card">
          <div class="card-header">
            <h3 class="h5 mb-0"><i class="flaticon-car-1 mr-2"></i>Riwayat Booking</h3>
          </div>
          <div class="card-body">
            @if($bookings->count() > 0)
              @foreach($bookings as $booking)
              <div class="card mb-4 shadow-sm">
                <div class="card-body">
                  <div class="row align-items-center">
                    <div class="col-md-2">
                      <img src="{{ Storage::url($booking->car->image ?? 'frontend/images/img_1.jpg') }}" class="img-fluid rounded" alt="{{ $booking->car->nama_mobil ?? 'Mobil' }}" style="height: 120px; object-fit: cover;">
                    </div>
                    <div class="col-md-7">
                      <h5 class="mb-1">{{ $booking->car->nama_mobil ?? 'Mobil' }}</h5>
                      <p class="mb-1"><strong>Harga:</strong> Rp {{ number_format($booking->car->price ?? 0,0,',','.') }}/hari</p>
                      <p class="mb-1"><strong>VA Number:</strong> {{ $booking->va_number }}</p>
                      <p class="mb-1"><strong>Tanggal Booking:</strong> {{ $booking->created_at->format('d/m/Y H:i') }}</p>
                      <p class="mb-0">
                        <strong>Status:</strong> 
                        @switch($booking->status)
                          @case('pending') <span class="badge badge-warning px-2 py-1">Menunggu Pembayaran</span> @break
                          @case('paid') <span class="badge badge-info px-2 py-1">Dibayar</span> @break
                          @case('confirmed') <span class="badge badge-success px-2 py-1">Dikonfirmasi</span> @break
                          @case('cancelled') <span class="badge badge-danger px-2 py-1">Dibatalkan</span> @break
                        @endswitch
                      </p>
                    </div>
                    <div class="col-md-3 text-right">
                      @if($booking->status == 'pending')
                      <a href="{{ route('booking.pembayaran', $booking) }}" class="btn btn-primary btn-sm mb-2">Bayar Sekarang</a>
                      @endif
                    </div>
                  </div>
                </div>
              </div>
              @endforeach
              <div class="d-flex justify-content-center">
                {{ $bookings->appends(request()->query())->links() }}
              </div>
            @else
            <div class="text-center py-5">
              <i class="flaticon-car-2 display-1 text-muted mb-4"></i>
              <h4>Belum ada riwayat booking</h4>
              <p class="text-muted">Mulai sewa mobil favorit Anda sekarang!</p>
              <a href="{{ route('car.index') }}" class="btn btn-primary btn-lg">Cari Mobil</a>
            </div>
            @endif
          </div>
        </div>
      </div>
    </div>

    {{-- Info Note --}}
    <div class="row mt-5">
      <div class="col-lg-12">
        <div class="alert alert-info border-0 rounded-lg">
          <h5 class="alert-heading mb-3"><i class="flaticon-info mr-2"></i>Penting!</h5>
          <p class="mb-3">Jika sudah melakukan booking, admin kami akan menghubungi Anda melalui nomor <strong>0812-3456-7890</strong> untuk konfirmasi dan detail lebih lanjut.</p>
          <hr>
          <p class="mb-0"><strong>Titik Pengambilan Mobil:</strong><br>Jl. Sudirman No. 123, Thamrin, Jakarta Pusat 10220<br><small>*Mohon datang 30 menit sebelum jadwal pengambilan.</small></p>
        </div>
      </div>
    </div>

  </div>
</div>

{{-- Edit Profile Modal --}}
<div class="modal fade" id="editProfile" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit Profil</h5>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
        <form action="{{ route('user.profile.update') }}" method="POST">
        @csrf @method('PUT')
        <div class="modal-body">
          <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
          </div>
          <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
          </div>
          <div class="form-group">
            <label>Password Baru (kosongkan jika tidak ingin ubah)</label>
            <input type="password" name="password" class="form-control">
          </div>
          <div class="form-group">
            <label>Konfirmasi Password</label>
            <input type="password" name="password_confirmation" class="form-control">
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

@push('script-alt')
<script>
$(document).ready(function(){
  $('[data-toggle="modal"]').modal({show: false});
});
</script>
@endpush
@endsection

