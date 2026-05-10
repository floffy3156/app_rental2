@extends('layouts.guest')

@section('content')
    <div class="card-body login-card-body" style="background: white; border-radius: 24px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); padding: 40px;">
        
        <!-- Header Minimalis -->
        <div class="text-center mb-5">
            <div class="mb-3">
                <i class="fas fa-user-plus" style="font-size: 48px; color: #3b82f6;"></i>
            </div>
            <h2 style="font-size: 28px; font-weight: 600; color: #111827; margin-bottom: 8px;">Daftar Akun</h2>
            <p style="color: #6b7280; font-size: 14px; margin: 0;">Buat akun baru untuk memulai</p>
        </div>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- Name Field -->
            <div class="mb-4">
                <label for="name" style="display: block; font-size: 14px; font-weight: 500; color: #374151; margin-bottom: 8px;">
                    {{ __('Nama Lengkap') }}
                </label>
                <input type="text" 
                    name="name" 
                    id="name"
                    class="form-control @error('name') is-invalid @enderror" 
                    placeholder="Masukkan nama lengkap" 
                    value="{{ old('name') }}"
                    required autocomplete="name" autofocus
                    style="width: 100%; padding: 12px; border: 1px solid #e5e7eb; border-radius: 8px; font-size: 14px; transition: all 0.2s;">
                @error('name')
                <span class="error invalid-feedback" style="color: #ef4444; font-size: 13px; margin-top: 5px; display: block;">
                    {{ $message }}
                </span>
                @enderror
            </div>

            <!-- Email Field -->
            <div class="mb-4">
                <label for="email" style="display: block; font-size: 14px; font-weight: 500; color: #374151; margin-bottom: 8px;">
                    {{ __('Email') }}
                </label>
                <input type="email" 
                    name="email" 
                    id="email"
                    class="form-control @error('email') is-invalid @enderror" 
                    placeholder="contoh@email.com" 
                    value="{{ old('email') }}"
                    required autocomplete="email"
                    style="width: 100%; padding: 12px; border: 1px solid #e5e7eb; border-radius: 8px; font-size: 14px; transition: all 0.2s;">
                @error('email')
                <span class="error invalid-feedback" style="color: #ef4444; font-size: 13px; margin-top: 5px; display: block;">
                    {{ $message }}
                </span>
                @enderror
            </div>

            <!-- Password Field -->
            <div class="mb-4">
                <label for="password" style="display: block; font-size: 14px; font-weight: 500; color: #374151; margin-bottom: 8px;">
                    {{ __('Password') }}
                </label>
                <input type="password" 
                    name="password" 
                    id="password"
                    class="form-control @error('password') is-invalid @enderror" 
                    placeholder="Minimal 8 karakter" 
                    required autocomplete="new-password"
                    style="width: 100%; padding: 12px; border: 1px solid #e5e7eb; border-radius: 8px; font-size: 14px; transition: all 0.2s;">
                @error('password')
                <span class="error invalid-feedback" style="color: #ef4444; font-size: 13px; margin-top: 5px; display: block;">
                    {{ $message }}
                </span>
                @enderror
            </div>

            <!-- Confirm Password Field -->
            <div class="mb-4">
                <label for="password_confirmation" style="display: block; font-size: 14px; font-weight: 500; color: #374151; margin-bottom: 8px;">
                    {{ __('Konfirmasi Password') }}
                </label>
                <input type="password" 
                    name="password_confirmation" 
                    id="password_confirmation"
                    class="form-control @error('password_confirmation') is-invalid @enderror" 
                    placeholder="Masukkan ulang password" 
                    required autocomplete="new-password"
                    style="width: 100%; padding: 12px; border: 1px solid #e5e7eb; border-radius: 8px; font-size: 14px; transition: all 0.2s;">
            </div>

            <!-- Register Button -->
            <div style="margin-bottom: 24px;">
                <button type="submit"
                    style="width: 100%; background: #3b82f6; color: white; border: none; padding: 12px; border-radius: 8px; font-size: 14px; font-weight: 500; cursor: pointer; transition: all 0.2s;">
                    {{ __('Daftar Sekarang') }}
                </button>
            </div>
        </form>

        <!-- Link to Login -->
        <div style="text-align: center; padding-top: 20px; border-top: 1px solid #f3f4f6;">
            <p style="color: #6b7280; font-size: 14px; margin: 0;">
                Sudah punya akun? 
                <a href="{{ route('login') }}" 
                    style="color: #3b82f6; text-decoration: none; font-weight: 500; transition: color 0.2s;">
                    Login di sini
                </a>
            </p>
        </div>
        
    </div>
    <!-- /.login-card-body -->
@endsection

@push('styles')
<style>
    /* Input focus effects */
    .form-control:focus {
        outline: none;
        border-color: #3b82f6 !important;
        box-shadow: 0 0 0 3px rgba(59,130,246,0.1);
    }
    
    /* Button hover effect */
    button[type="submit"]:hover {
        background: #2563eb !important;
        transform: translateY(-1px);
    }
    
    /* Link hover effect */
    a:hover {
        color: #2563eb !important;
        text-decoration: underline;
    }
    
    /* Error input styling */
    .form-control.is-invalid {
        border-color: #ef4444 !important;
    }
    
    .form-control.is-invalid:focus {
        box-shadow: 0 0 0 3px rgba(239,68,68,0.1);
    }
    
    /* Smooth transition untuk semua elemen */
    .form-control, button, a {
        transition: all 0.2s ease;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .login-card-body {
            padding: 30px 20px !important;
        }
        
        h2 {
            font-size: 24px !important;
        }
    }
</style>
@endpush