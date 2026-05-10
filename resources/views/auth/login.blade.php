@extends('layouts.guest')

@section('content')
    <div class="card-body login-card-body" style="background: white; border-radius: 24px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); padding: 40px;">
        
        <!-- Header Minimalis -->
        <div class="text-center mb-5">
            <div class="mb-3">
                <i class="fas fa-car" style="font-size: 48px; color: #3b82f6;"></i>
            </div>
            <h2 style="font-size: 28px; font-weight: 600; color: #111827; margin-bottom: 8px;">Selamat Datang</h2>
            <p style="color: #6b7280; font-size: 14px; margin: 0;">Silakan login untuk melanjutkan</p>
        </div>

        <form action="{{ route('login') }}" method="post">
            @csrf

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
                    required autofocus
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
                    placeholder="Masukkan password" 
                    required
                    style="width: 100%; padding: 12px; border: 1px solid #e5e7eb; border-radius: 8px; font-size: 14px; transition: all 0.2s;">
                @error('password')
                <span class="error invalid-feedback" style="color: #ef4444; font-size: 13px; margin-top: 5px; display: block;">
                    {{ $message }}
                </span>
                @enderror
            </div>

            <!-- Remember Me & Login Button -->
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
                <div class="icheck-primary" style="display: flex; align-items: center;">
                    <input type="checkbox" 
                        id="remember" 
                        name="remember"
                        style="width: 16px; height: 16px; margin-right: 8px;">
                    <label for="remember" style="color: #6b7280; font-size: 14px; margin: 0;">
                        {{ __('Remember Me') }}
                    </label>
                </div>
                
                <button type="submit" 
                    style="background: #3b82f6; color: white; border: none; padding: 10px 24px; border-radius: 8px; font-size: 14px; font-weight: 500; cursor: pointer; transition: all 0.2s;">
                    {{ __('Login') }}
                </button>
            </div>
        </form>

        @if (Route::has('password.request'))
            <div style="text-align: center; padding-top: 20px; border-top: 1px solid #f3f4f6;">
                <a href="{{ route('password.request') }}" 
                    style="color: #6b7280; font-size: 13px; text-decoration: none; transition: color 0.2s;">
                    {{ __('Forgot Your Password?') }}
                </a>
            </div>
        @endif
        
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
        color: #3b82f6 !important;
    }
    
    /* Checkbox styling */
    input[type="checkbox"] {
        cursor: pointer;
        accent-color: #3b82f6;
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