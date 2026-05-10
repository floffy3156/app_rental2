@extends('layouts.app')

@section('content')
<!-- Content Header (Page header) -->
<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0">Dashboard Admin</h1>
      </div><!-- /.col -->
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="#">Home</a></li>
          <li class="breadcrumb-item active">Dashboard</li>
        </ol>
      </div><!-- /.col -->
    </div><!-- /.row -->
  </div><!-- /.container-fluid -->
</div>
<!-- /.content-header -->

<!-- Main content -->
<section class="content">
  <div class="container-fluid">
    <!-- Small boxes (Stat box) -->
    <div class="row">
      <div class="col-lg-3 col-6">
        <!-- small box -->
        <div class="small-box bg-info">
          <div class="inner">
            <h3>{{ $stats['total_cars'] }}</h3>

            <p>Total Mobil</p>
          </div>
          <div class="icon">
            <i class="ion ion-bag"></i>
          </div>
          <a href="{{ route('admin.cars.index') }}" class="small-box-footer">Lihat <i class="fas fa-arrow-circle-right"></i></a>
        </div>
      </div>
      <!-- ./col -->
      <div class="col-lg-3 col-6">
        <!-- small box -->
        <div class="small-box bg-success">
          <div class="inner">
            <h3>{{ $stats['total_bookings'] }}</h3>

            <p>Total Booking</p>
          </div>
          <div class="icon">
            <i class="ion ion-stats-bars"></i>
          </div>
          <a href="{{ route('admin.bookings.index') }}" class="small-box-footer">Lihat <i class="fas fa-arrow-circle-right"></i></a>
        </div>
      </div>
      <!-- ./col -->
      <div class="col-lg-3 col-6">
        <!-- small box -->
        <div class="small-box bg-warning">
          <div class="inner">
            <h3>{{ $stats['pending_bookings'] }}</h3>

            <p>Pending Booking</p>
          </div>
          <div class="icon">
            <i class="ion ion-person-add"></i>
          </div>
          <a href="{{ route('admin.bookings.index') }}" class="small-box-footer">Lihat <i class="fas fa-arrow-circle-right"></i></a>
        </div>
      </div>
      <!-- ./col -->
      <div class="col-lg-3 col-6">
        <!-- small box -->
        <div class="small-box bg-danger">
          <div class="inner">
            <h3>{{ $stats['confirmed_bookings'] }}</h3>

            <p>Confirmed</p>
          </div>
          <div class="icon">
            <i class="ion ion-pie-graph"></i>
          </div>
          <a href="{{ route('admin.bookings.index') }}" class="small-box-footer">Lihat <i class="fas fa-arrow-circle-right"></i></a>
        </div>
      </div>
      <!-- ./col -->
    </div>
    <!-- /.row -->

    <!-- Main row -->
    <div class="row">
      <!-- Full Bookings List -->
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">List Booking Terbaru <a href="{{ route('admin.bookings.index') }}" class="btn btn-sm btn-primary float-right">Lihat Semua</a></h3>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table id="bookings-table" class="table table-bordered table-striped">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>User</th>
                    <th>Mobil</th>
                    <th>Status</th>
                    <th>VA</th>
                    <th>Date</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($bookings as $booking)
                  <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $booking->user->name ?? $booking->nama_lengkap }}</td>
                    <td>{{ $booking->car->nama_mobil ?? '-' }}</td>
                    <td>
                      @switch($booking->status)
                        @case('pending') <span class="badge badge-warning">Pending</span> @break
                        @case('paid') <span class="badge badge-info">Paid</span> @break
                        @case('confirmed') <span class="badge badge-success">Confirmed</span> @break
                        @case('cancelled') <span class="badge badge-danger">Cancelled</span> @break
                      @endswitch
                    </td>
                    <td>{{ $booking->va_number }}</td>
                    <td>{{ $booking->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                      <a href="#" class="btn btn-sm btn-info">View</a>
                      <form action="{{ route('admin.bookings.destroy', $booking) }}" method="POST" style="display:inline;" onclick="return confirm('Hapus?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                      </form>
                    </td>
                  </tr>
                  @empty
                  <tr>
                    <td colspan="7" class="text-center">Belum ada booking. Buat test booking dari frontend.</td>
                  </tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>
          <div class="card-footer">
            {{ $bookings->links() }}
          </div>
        </div>
      </div>
      <!-- Recent Cars keep small -->
      <div class="col-md-4">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">Recent Cars</h3>
          </div>
          <div class="card-body p-0">
            <ul class="products-list product-list-in-card pl-2 pr-2">
              @foreach($stats['recent_cars'] as $car)
              <li class="item">
                <div class="product-img">
                  <img src="{{ $car->image ? asset('storage/' . $car->image) : asset('images/car-placeholder.jpg') }}" alt="Product Image" class="img-size-50">
                </div>
                <div class="product-info">
                  <a href="{{ route('admin.cars.edit', $car) }}" class="product-title">{{ $car->nama_mobil }}
                    <span class="badge badge-warning float-right">Rp {{ number_format($car->price,0,',','.') }}/hari</span>
                  </a>
                  <span class="product-description">{{ $car->type->nama ?? 'N/A' }}</span>
                </div>
              </li>
              @endforeach
            </ul>
          </div>
          <div class="card-footer text-center">
            <a href="{{ route('admin.cars.index') }}" class="uppercase">View All Cars</a>
          </div>
        </div>
      </div>
      <!-- /.col -->

      <!-- Recent Cars -->
      <div class="col-md-4">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">Recent Cars</h3>
          </div>
          <!-- /.card-header -->
          <div class="card-body p-0">
            <ul class="products-list product-list-in-card pl-2 pr-2">
              @foreach($stats['recent_cars'] as $car)
              <li class="item">
                <div class="product-img">
                  <img src="{{ $car->image ? asset('storage/' . $car->image) : asset('images/car-placeholder.jpg') }}" alt="Product Image" class="img-size-50">
                </div>
                <div class="product-info">
                  <a href="{{ route('admin.cars.edit', $car) }}" class="product-title">{{ $car->nama_mobil }}
                    <span class="badge badge-warning float-right">Rp {{ number_format($car->price,0,',','.') }}/hari</span>
                  </a>
                  <span class="product-description">{{ $car->type->nama ?? 'N/A' }}</span>
                </div>
              </li>
              @endforeach
            </ul>
          </div>
          <!-- /.card-body -->
          <div class="card-footer text-center">
            <a href="{{ route('admin.cars.index') }}" class="uppercase">View All Cars</a>
          </div>
        </div>
        <!-- /.card -->
      </div>
      <!-- /.col -->
    </div>
    <!-- /.row (main row) -->
  </div><!-- /.container-fluid -->
</section>
<!-- /.content -->
@endsection

