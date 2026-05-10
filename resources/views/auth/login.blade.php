@extends('layouts.guest')

@section('content')
    <div class="card-body login-card-body" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 20px; box-shadow: 0 20px 60px rgba(0,0,0,0.3);">
        <!-- Logo/Icon Area -->
        <div class="text-center mb-4">
            <div class="rounded-circle bg-white d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px; box-shadow: 0 5px 15px rgba(0,0,0,0.2);">
                <i class="fas fa-car" style="font-size: 40px; color: #667eea;"></i>
            </div>
            <h3 class="mt-3 mb-1 text-white font-weight-bold">App Rental</h3>
            <p class="text-white-50">Silakan login untuk melanjutkan</p>
        </div>

        <p class="login-box-msg text-white text-center mb-4" style="font-size: 16px;">{{ __('Login') }}</p>

        <form action="{{ route('login') }}" method="post">
            @csrf

            <div class="input-group mb-3">
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                    placeholder="{{ __('Email') }}" required autofocus
                    style="border-radius: 50px; border: none; padding: 12px 20px; background: rgba(255,255,255,0.95);">
                <div class="input-group-append">
                    <div class="input-group-text" style="border-radius: 0 50px 50px 0; border: none; background: rgba(255,255,255,0.95);">
                        <span class="fas fa-envelope" style="color: #667eea;"></span>
                    </div>
                </div>
                @error('email')
                <span class="error invalid-feedback">
                    {{ $message }}
                </span>
                @enderror
            </div>

            <div class="input-group mb-3">
                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" 
                    placeholder="{{ __('Password') }}" required
                    style="border-radius: 50px; border: none; padding: 12px 20px; background: rgba(255,255,255,0.95);">
                <div class="input-group-append">
                    <div class="input-group-text" style="border-radius: 0 50px 50px 0; border: none; background: rgba(255,255,255,0.95);">
                        <span class="fas fa-lock" style="color: #667eea;"></span>
                    </div>
                </div>
                @error('password')
                <span class="error invalid-feedback">
                    {{ $message }}
                </span>
                @enderror
            </div>

            <div class="row">
                <div class="col-8">
                    <div class="icheck-primary">
                        <input type="checkbox" id="remember" name="remember" style="transform: scale(1.1);">
                        <label for="remember" style="color: white; font-weight: 400;">
                            {{ __('Remember M2e') }}
                        </label>
                    </div>
                </div>
                <!-- /.col -->
                <div class="col-4">
                    <button type="submit" class="btn btn-block" style="border-radius: 50px; background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%); color: white; border: none; padding: 10px; font-weight: bold; transition: transform 0.2s;">
                        {{ __('Login') }}
                    </button>
                </div>
                <!-- /.col -->
            </div>
        </form>

        @if (Route::has('password.request'))
            <p class="mb-1 text-center mt-3">
                <a href="{{ route('password.request') }}" style="color: white; text-decoration: none; opacity: 0.9; transition: opacity 0.2s;">
                    <i class="fas fa-key"></i> {{ __('Forgot Your Password?') }}
                </a>
            </p>
        @endif
        
        <!-- Additional Info -->
        <div class="text-center mt-4">
            <small class="text-white-50">
                <i class="fas fa-shield-alt"></i> Sistem Aman & Terpercaya
            </small>
        </div>
    </div>
    <!-- /.login-card-body -->
@endsection

@push('styles')
<style>
    /* Hover effects untuk tombol */
    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
    
    /* Effect untuk input fields */
    .form-control:focus {
        box-shadow: 0 0 15px rgba(102, 126, 234, 0.5);
        transform: scale(1.02);
    }
    
    /* Smooth transition untuk semua elemen */
    .form-control, .btn {
        transition: all 0.3s ease;
    }
    
    /* Custom checkbox styling */
    .icheck-primary label:hover {
        cursor: pointer;
        opacity: 0.8;
    }
    
    /* Animasi fade in untuk card */
    .login-card-body {
        animation: fadeInUp 0.8s ease-out;
    }
    
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>
@endpush