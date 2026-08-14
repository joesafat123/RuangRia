<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'RUANGRIA')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600;700;800&family=Quicksand:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('images/favicon-32.png') }}">
    @stack('styles')
</head>
<body>
    @auth
    <nav class="navbar navbar-expand-lg navbar-dark bd-navbar mb-2">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}">
                <img src="{{ asset('images/logo-icon-64.png') }}" alt="RUANGRIA" class="bd-navbar-logo"> RUANGRIA
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMain">
                <ul class="navbar-nav me-auto">
                    @if(auth()->user()->isAdmin())
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.categories.index') }}">Kategori</a></li>
                        @if(Route::has('admin.themes.index'))
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.themes.index') }}">🎭 Tema</a></li>
                        @endif
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.units.index') }}">Unit</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.users.index') }}">Anggota</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.loans.index') }}">Peminjaman</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.loans.history') }}">Riwayat</a></li>
                        @if(Route::has('admin.audit.index'))
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.audit.index') }}">🔗 Audit Log</a></li>
                        @endif
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('units.index') }}">Cari Unit</a></li>
                        @if(Route::has('recommend.index'))
                        <li class="nav-item"><a class="nav-link" href="{{ route('recommend.index') }}">✨ Rekomendasi</a></li>
                        @endif
                        <li class="nav-item"><a class="nav-link" href="{{ route('loans.index') }}">Peminjaman Saya</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('profile.edit') }}">Profil</a></li>
                    @endif
                </ul>
                <ul class="navbar-nav align-items-lg-center">
                    @if(Route::has('notifications.index'))
                    <li class="nav-item me-2">
                        <a class="nav-link position-relative" href="{{ route('notifications.index') }}" title="Notifikasi">
                            🔔
                            @php $unread = auth()->user()->notifications()->whereNull('read_at')->count(); @endphp
                            @if($unread > 0)
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:.6rem;">{{ $unread }}</span>
                            @endif
                        </a>
                    </li>
                    @endif
                    <li class="nav-item d-flex align-items-center me-3 mt-2 mt-lg-0">
                        <span class="text-white small">{{ auth()->user()->name }}
                            <span class="badge bg-light text-dark badge-role ms-1">{{ auth()->user()->role }}</span>
                        </span>
                    </li>
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button class="btn btn-outline-light btn-sm" type="submit">Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    @endauth

    <div class="container my-4">
        @if (session('status'))
            <div class="alert alert-success">✅ {{ session('status') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">⚠️ {{ session('error') }}</div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
