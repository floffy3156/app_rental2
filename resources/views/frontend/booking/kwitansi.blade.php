@extends('frontend.layout')

@section('title', 'Kwitansi Booking - ' . $booking->car->nama_mobil)

@section('content')
<style>
@media print {
  .no-print { display: none !important; }
  body { font-size: 12pt; }
  .fixed-header { position: static !important; }
}
.kwitansi-header { 
  border-bottom: 3px solid #007bff; 
  padding-bottom: 10px; 
  margin-bottom: 20px; 
  background: linear-gradient(135deg, #007bff, #0056b3); 
  color: white;
}
.print-btn { position: fixed; top: 20px; right: 20px; z-index: 10000; }
.fixed-header { 
  position: fixed; 
  top: 0; 
  left: 0; 
  right: 0; 
  z-index: 9999; 
  background: white; 
  box-shadow: 0 2px 10px rgba(0,0,0,0.1); 
  padding: 10px 0;
}
body { padding-top: 80px; }
</style>

<!-- Fixed Header - Tidak ikut scroll -->
<header class="fixed-header no-print">
  <div class="container text-center">
    <h3><i class="fas fa-receipt text-primary mr-2"></i>KWITANSI BOOKING</h3>
    <small>Rental Mobil Terpercaya</small>
  </div>
</header>

<div class="print-btn no-print">
  <button onclick="window.print()" class="btn btn-success btn-lg">
    <i class="fas fa-print mr-2"></i>Cetak Kwitansi
  </button>
</div>

<div class="container mt-5">
  @if(session()->has('message'))
  <div class="alert alert-{{ session('alert-type', 'info') }} alert-dismissible fade show mb-4">
    {{ session('message') }}
    <button type="button" class="close" data-dismiss="alert">&times;</button>
  </div>
  @endif
  
  <div class="row justify-content-center">
    <div class="col-lg-10">
      <div class="card shadow-lg">
        <div class="card-header bg-primary text-white text-center kwitansi-header">
          <h2>KWITANSI BOOKING MOBIL SEWA</h2>
          <p class="mb-0 lead">No. {{ $booking->id }} | Tanggal: {{ $booking->created_at->format('d F Y H:i') }}</p>
        </div>
        
        <div class="card-body p-5">
          <!-- Detail Pelanggan -->
          <div class="row mb-4">
            <div class="col-md-6 border-right">
              <h5 class="mb-3"><i class="fas fa-user mr-2"></i>Detail Pelanggan</h5>
              <table class="table table-borderless">
                <tr><td><strong>Nama Lengkap:</strong></td><td>{{ $booking->nama_lengkap }}</td></tr>
                <tr><td><strong>Alamat:</strong></td><td>{{ $booking->alamat_lengkap }}</td></tr>
                <tr><td><strong>WhatsApp:</strong></td><td><a href="tel:{{ $booking->nomer_wa }}" class="text-primary">{{ $booking->nomer_wa }}</a></td></tr>
                <tr><td><strong>No. KTP:</strong></td><td>{{ $booking->no_ktp }}</td></tr>
              </table>
            </div>
            <div class="col-md-6">
              <h5 class="mb-3"><i class="fas fa-car mr-2"></i>Detail Mobil</h5>
              <table class="table table-borderless">
                <tr><td><strong>Mobil:</strong></td><td>{{ $booking->car->nama_mobil }}</td></tr>
                <tr><td><strong>Harga Sewa:</strong></td><td>Rp {{ number_format($booking->car->price, 0, ',', '.') }} / hari</td></tr>
                <tr><td><strong>Status:</strong></td><td><span class="badge badge-{{ $booking->status == 'pending' ? 'warning' : 'success' }}">{{ ucfirst($booking->status) }}</span></td></tr>
                <tr><td><strong>VA Number:</strong></td><td><strong>{{ $booking->va_number }}</strong></td></tr>
              </table>
            </div>
          </div>
          
          <hr class="my-4">
          
          <!-- Jaminan & Pengambilan -->
          <div class="row mb-4">
            <div class="col-md-6">
              <h5 class="mb-3"><i class="fas fa-shield-alt mr-2"></i>Jaminan</h5>
              <table class="table table-borderless">
                <tr><td><strong>Jaminan:</strong></td><td>{{ $booking->jaminan }}</td></tr>
                <tr><td><strong>PBB Asli:</strong></td><td><span class="badge badge-success">{{ $booking->pbb_asli ? 'Ya' : 'Tidak' }}</span></td></tr>
              </table>
            </div>
            <div class="col-md-6">
              <h5 class="mb-3"><i class="fas fa-map-marker-alt mr-2"></i>Alamat Pengambilan</h5>
              <div class="alert alert-info">
                <strong>Jl. Sudirman No. 123</strong><br>
                Thamrin, Jakarta Pusat 10220<br>
                <strong>Telp Admin: 0812-3456-7890</strong>
              </div>
            </div>
          </div>
          
          <div class="alert alert-warning shadow-sm">
            <h5 class="alert-heading"><i class="fas fa-exclamation-triangle mr-2"></i>Catatan Penting</h5>
            <ul class="mb-0">
              <li>Lakukan pembayaran ke VA di atas</li>
              <li>Hubungi admin 0812-3456-7890 setelah bayar</li>
              <li>Mobil siap setelah status <strong>confirmed</strong></li>
              <li><strong>Screenshot kwitansi ini sebagai bukti sah!</strong></li>
            </ul>
          </div>
          
          <div class="text-center mt-5 no-print">
            <button onclick="window.print()" class="btn btn-success btn-lg px-5 shadow">
              <i class="fas fa-download mr-2"></i>Cetak & Screenshot Bukti
            </button>
          </div>
        </div>
        
        <div class="card-footer bg-gradient-primary text-white text-center py-3">
          <h6>Terima kasih telah booking di Rental Mobil kami!</h6>
          <small>© {{ date('Y') }} - Bukti sah & sah legal</small>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Fixed Buttons Bottom -->
<div class="no-print fixed-bottom bg-light border-top p-3 text-center" style="z-index: 1000; box-shadow: 0 -2px 10px rgba(0,0,0,0.1);">
  <div class="container">
    <a href="{{ route('riwayat.booking') }}" class="btn btn-secondary mr-2">Dashboard</a>
    <a href="{{ route('homepage') }}" class="btn btn-info mr-2">Homepage</a>
    <button onclick="window.print()" class="btn btn-success">Print</button>
  </div>
</div>

@endsection

@push('js')
<script>
window.addEventListener('scroll', function() {
  const header = document.querySelector('.fixed-header');
  if (header) header.style.background = 'rgba(255,255,255,0.95)';
});

if (window.matchMedia('print').matches) {
  document.querySelectorAll('.no-print').forEach(el => el.style.display = 'none');
  document.querySelector('.fixed-header').style.display = 'none';
}
</script>
@endpush

