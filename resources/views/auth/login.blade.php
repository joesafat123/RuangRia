@extends('layouts.app')
@section('title', 'Login')
@section('content')
<div class="bd-auth-wrap">
    <div class="bd-auth-card">
        <div class="card p-4">
            <div class="card-body">
                <div class="bd-logo-badge"><img src="{{ asset('images/logo-icon-128.png') }}" alt="RUANGRIA"></div>
                <h4 class="text-center mb-1 fw-display">RUANGRIA</h4>
                <p class="text-center bd-muted mb-4">Sewa properti dekorasi ulang tahun, gampang & seru</p>

                @if (session('status'))
                    <div class="alert alert-success">{{ session('status') }}</div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required autofocus>
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" name="remember" class="form-check-input" id="remember">
                        <label class="form-check-label" for="remember">Ingat saya</label>
                    </div>
                    <button type="submit" class="btn btn-bd w-100">Login</button>
                </form>
                <p class="text-center mt-3 mb-0 bd-muted">Belum punya akun? <a href="{{ route('register') }}" class="fw-bold text-decoration-none" style="color:var(--bd-primary)">Daftar</a></p>
            </div>
        </div>
    </div>
</div>
@endsection
