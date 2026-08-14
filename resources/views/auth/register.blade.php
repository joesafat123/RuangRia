@extends('layouts.app')
@section('title', 'Daftar Akun')
@section('content')
<div class="bd-auth-wrap">
    <div class="bd-auth-card">
        <div class="card p-4">
            <div class="card-body">
                <div class="bd-logo-badge"><img src="{{ asset('images/logo-icon-128.png') }}" alt="RUANGRIA"></div>
                <h4 class="text-center mb-1 fw-display">Daftar Akun</h4>
                <p class="text-center bd-muted mb-4">Gabung jadi anggota RUANGRIA</p>

                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required autofocus>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required>
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-bd w-100">Daftar</button>
                </form>
                <p class="text-center mt-3 mb-0 bd-muted">Sudah punya akun? <a href="{{ route('login') }}" class="fw-bold text-decoration-none" style="color:var(--bd-primary)">Login</a></p>
            </div>
        </div>
    </div>
</div>
@endsection
