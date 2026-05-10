@extends('layouts.app')

@section('content')

    <!-- Main content -->
    <section class="content pt-4">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">

            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Semua Data Booking</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <div class="table-responsive">
                    <table id="data-table" class="table table-bordered table-striped">
                    <thead>
                    <tr>
                        <th>No</th>
                        <th>User</th>
                        <th>Nama Lengkap</th>
                        <th>No KTP</th>
                        <th>Alamat</th>
                        <th>WA</th>
                        <th>Jaminan</th>
                        <th>PBB Asli</th>
                        <th>Status</th>
                        <th>VA Number</th>
                        <th>Mobil</th>
                        <th>Action</th>
                    </tr>
                    </thead>
                    <tbody>
                        @forelse($bookings as $booking)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $booking->user->name ?? '-' }}</td>
                                <td>{{ $booking->nama_lengkap }}</td>
                                <td>{{ $booking->no_ktp }}</td>
                                <td>{{ Str::limit($booking->alamat_lengkap, 30) }}</td>
                                <td><a href="tel:{{ $booking->nomer_wa }}">{{ $booking->nomer_wa }}</a></td>
                                <td><span class="badge badge-info">{{ $booking->jaminan }}</span></td>
                                <td>{{ $booking->pbb_asli ? 'Ya' : 'Tidak' }}</td>
                                <td>
                                  @switch($booking->status)
                                    @case('pending') <span class="badge badge-warning">Pending</span> @break
                                    @case('paid') <span class="badge badge-info">Paid</span> @break
                                    @case('confirmed') <span class="badge badge-success">Confirmed</span> @break
                                    @case('cancelled') <span class="badge badge-danger">Cancelled</span> @break
                                    @default <span class="badge badge-secondary">{{ $booking->status }}</span>
                                  @endswitch
                                </td>
                                <td><code>{{ $booking->va_number }}</code></td>
                                <td>{{ $booking->car->nama_mobil ?? '-' }}</td>
                                <td>
                                <div class="btn-group btn-group-sm">
                                    <form onclick="return confirm('are you sure !')" action="{{ route('admin.bookings.destroy', $booking) }}" method="POST" style="display:inline;">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-danger"><i class="fa fa-trash"></i></button>
                                    </form>
                                    @if($booking->status == 'pending')
                                    <form action="{{ route('admin.bookings.confirm', $booking) }}" method="POST" style="display:inline;" onclick="return confirm('Konfirmasi booking?')">
                                        @csrf
                                        <button class="btn btn-sm btn-success"><i class="fa fa-check"></i> Konfirmasi</button>
                                    </form>
                                    @elseif($booking->status == 'paid')
                                    <form action="{{ route('admin.bookings.cancel', $booking) }}" method="POST" style="display:inline;" onclick="return confirm('Cancel?')">
                                        @csrf
                                        <button class="btn btn-sm btn-warning"><i class="fa fa-times"></i> Cancel</button>
                                    </form>
                                    @endif
                                </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="12" class="text-center">Data Kosong !</td>
                            </tr>
                        @endforelse
                    </tbody>
                    </table>
                </div>
              </div>
              <!-- /.card-body -->
              <div class="card-footer">
                {{ $bookings->links() }}
              </div>
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </div>
      <!-- /.container-fluid -->
    </section>
    <!-- /.content -->
@endsection

@push('style-alt')
  <!-- DataTables -->
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.3/css/jquery.dataTables.min.css">
@endpush

@push('script-alt') 
    <script src="https://code.jquery.com/jquery-3.6.3.min.js" integrity="sha256-pvPw+upLPUjgMXY0G+8O0xUf+/Im1MZjXxxgOcBQBXU=" crossorigin="anonymous"></script>
    <script src="https://cdn.datatables.net/1.13.3/js/jquery.dataTables.min.js"></script>
    <script>
    $(document).ready(function() {
        $('#data-table').DataTable({
            "responsive": true, 
            "lengthChange": true, 
            "autoWidth": false,
            "pageLength": 25
        });
    });
    </script>
@endpush

