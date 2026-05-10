@extends('frontend.layout')

@section('content')
<div
        class="hero inner-page"
        style="background-image: url('{{ asset('frontend/images/hero_1_a.jpg') }}')"
      >
        <div class="container">
         
        </div>
      </div>

      <div class="site-section bg-light">
        <div class="container">
          <div class="row justify-content-center">
            <div class="col-lg-8">
            @if(count($errors) > 0 )
        <div class="content-header mb-0 pb-0">
            <div class="container-fluid">
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <ul class="p-0 m-0" style="list-style: none;">
                        @foreach($errors->all() as $error)
                        <li>{{$error}}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
        @endif
        @if(session()->has('message'))
            <div class="content-header mb-0 pb-0">
                <div class="container-fluid">
                    <div class="mb-0 alert alert-{{ session()->get('alert-type') }} alert-dismissible fade show" role="alert">
                        <strong>{{ session()->get('message') }}</strong>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div> 
                </div><!-- /.container-fluid -->
            </div>
        @endif
<h2 class="section-heading"><strong>FORM BOOKING</strong></h2>
              <!-- Car Detail -->
              <div class="card mb-4">
                <img src="{{ Storage::url($car->image) }}" class="card-img-top" alt="{{ $car->nama_mobil }}">
                <div class="card-body">
                  <h5 class="card-title">{{ $car->nama_mobil }}</h5>
                  <p class="card-text">{{ $car->description }}</p>
                  <p class="rent-price"><strong>Rp {{ number_format($car->price,0,',','.') }}</strong>/hari</p>
                  <p>Pintu: {{ $car->pintu }} | Penumpang: {{ $car->penumpang }}</p>
                </div>
              </div>
              <div class="card p-5">
              <form action="{{ route('car.store') }}" method="post" id="bookingForm">
                @csrf
                <input type="hidden" name="car_id" value="{{ $car->id }}">
                <div class="form-group">
                    <label for="nama_lengkap">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" class="form-control @error('nama_lengkap') is-invalid @enderror" id="nama_lengkap" required>
                    @error('nama_lengkap') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label for="alamat_lengkap">Alamat Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="alamat_lengkap" value="{{ old('alamat_lengkap') }}" class="form-control @error('alamat_lengkap') is-invalid @enderror" id="alamat_lengkap" required>
                    @error('alamat_lengkap') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label for="nomer_wa">No WA <span class="text-danger">*</span></label>
                    <input type="tel" name="nomer_wa" value="{{ old('nomer_wa') }}" class="form-control @error('nomer_wa') is-invalid @enderror" id="nomer_wa" required>
                    @error('nomer_wa') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label for="no_ktp">No KTP <span class="text-danger">*</span></label>
                    <input type="text" name="no_ktp" value="{{ old('no_ktp') }}" class="form-control @error('no_ktp') is-invalid @enderror" id="no_ktp" required>
                    @error('no_ktp') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label for="jaminan">Jaminan <span class="text-danger">*</span></label>
                    <select name="jaminan" class="form-control @error('jaminan') is-invalid @enderror" id="jaminan" required>
                        <option value="">Pilih Jaminan</option>
                        <option value="KTP" {{ old('jaminan') == 'KTP' ? 'selected' : '' }}>KTP</option>
                        <option value="SIM A" {{ old('jaminan') == 'SIM A' ? 'selected' : '' }}>SIM A</option>
                        <option value="SIM C" {{ old('jaminan') == 'SIM C' ? 'selected' : '' }}>SIM C</option>
                        <option value="KK" {{ old('jaminan') == 'KK' ? 'selected' : '' }}>KK</option>
                    </select>
                    @error('jaminan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label>
                        <input type="checkbox" name="pbb_asli" value="1" {{ old('pbb_asli') ? 'checked' : '' }} class="mr-2" required> Saya setuju memberikan PBB asli
                    </label>
                    @error('pbb_asli') <div class="text-danger">{{ $message }}</div> @enderror
                </div>
                <button type="submit" class="btn btn-primary btn-block btn-lg">Book Now</button>
              </form>

              </div>

            </div>
          </div>
        </div>
      </div>
@endsection