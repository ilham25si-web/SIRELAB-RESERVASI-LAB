@php
    $aktif = fn (string $pola) => request()->routeIs($pola) ? 'active' : '';
@endphp

<nav class="navbar navbar-expand-lg navbar-dark sticky-top shadow-sm no-print" style="background:#12315c">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('beranda') }}">
            <i class="bi bi-building"></i> SIRELAB <span class="text-info">PCR</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuUtama">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuUtama">
            <ul class="navbar-nav me-auto">
                @auth
                    @if (auth()->user()->role === 'admin')
                        <li class="nav-item"><a class="nav-link {{ request()->is('admin') ? 'active' : '' }}" href="{{ url('/admin') }}">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link {{ $aktif('admin.reservasi.*') }}" href="{{ route('admin.reservasi.index') }}">Reservasi</a></li>
                        <li class="nav-item"><a class="nav-link {{ $aktif('admin.laboratorium.*') }}" href="{{ route('admin.laboratorium.index') }}">Laboratorium</a></li>
                        <li class="nav-item"><a class="nav-link {{ $aktif('admin.fasilitas.*') }}" href="{{ route('admin.fasilitas.index') }}">Fasilitas</a></li>
                        <li class="nav-item"><a class="nav-link {{ $aktif('admin.laporan.*') }}" href="{{ route('admin.laporan.index') }}">Laporan</a></li>
                    @else
                        <li class="nav-item"><a class="nav-link {{ request()->is('pengguna') ? 'active' : '' }}" href="{{ url('/pengguna') }}">Beranda</a></li>
                        <li class="nav-item"><a class="nav-link {{ $aktif('laboratorium.*') }}" href="{{ route('laboratorium.index') }}">Laboratorium</a></li>
                        <li class="nav-item"><a class="nav-link {{ $aktif('reservasi.*') }}" href="{{ route('reservasi.index') }}">Riwayat Reservasi</a></li>
                    @endif
                @else
                    <li class="nav-item"><a class="nav-link {{ $aktif('laboratorium.*') }}" href="{{ route('laboratorium.index') }}">Laboratorium</a></li>
                @endauth
            </ul>

            <div class="d-flex align-items-center gap-2">
                @auth
                    <span class="text-white-50 me-1"><i class="bi bi-person-circle"></i> {{ auth()->user()->nama }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-outline-light btn-sm" type="submit">Keluar</button>
                    </form>
                @else
                    <a class="btn btn-outline-light btn-sm" href="{{ route('login') }}">Masuk</a>
                    <a class="btn btn-info btn-sm" href="{{ route('register') }}">Daftar</a>
                @endauth
            </div>
        </div>
    </div>
</nav>