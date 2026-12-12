@extends('layouts.app')

@section('judul', 'Beranda')

@section('isi')
    {{-- Banner utama --}}
    <div class="hero text-white rounded-4 p-4 p-md-5 mb-5 shadow text-center">
        <h1 class="display-5 fw-bold">Reservasi Laboratorium<br>Politeknik Caltex Riau</h1>
        <p class="lead opacity-75 mx-auto mb-4" style="max-width:660px">
            SIRELAB memudahkan mahasiswa dan dosen memesan laboratorium: lihat fasilitas dan jadwal,
            ajukan reservasi, lalu pantau persetujuannya secara online.
        </p>
        <div class="d-flex flex-wrap justify-content-center gap-2">
            <a class="btn btn-light btn-lg fw-semibold" href="{{ route('laboratorium.index') }}">
                <i class="bi bi-search"></i> Lihat Laboratorium
            </a>
            @guest
                <a class="btn btn-outline-light btn-lg" href="{{ route('register') }}">Daftar Sekarang</a>
            @else
                <a class="btn btn-outline-light btn-lg" href="{{ url(auth()->user()->role === 'admin' ? '/admin' : '/pengguna') }}">Ke Dashboard</a>
            @endguest
        </div>
    </div>

    {{-- Keunggulan --}}
    <div class="grid-lab mb-5">
        <div class="card border-0 shadow-sm kartu-hover">
            <div class="card-body p-4">
                <i class="bi bi-calendar-check fs-1 text-primary"></i>
                <h5 class="fw-bold mt-2">Jadwal Transparan</h5>
                <p class="text-muted mb-0">Lihat fasilitas dan jadwal tetap tiap laboratorium sebelum memesan.</p>
            </div>
        </div>
        <div class="card border-0 shadow-sm kartu-hover">
            <div class="card-body p-4">
                <i class="bi bi-lightning-charge fs-1 text-warning"></i>
                <h5 class="fw-bold mt-2">Reservasi Cepat</h5>
                <p class="text-muted mb-0">Ajukan dari mana saja. Sistem otomatis memeriksa bentrok jadwal.</p>
            </div>
        </div>
        <div class="card border-0 shadow-sm kartu-hover">
            <div class="card-body p-4">
                <i class="bi bi-bell fs-1 text-success"></i>
                <h5 class="fw-bold mt-2">Pantau Status</h5>
                <p class="text-muted mb-0">Ketahui reservasimu disetujui atau ditolak, lengkap dengan alasannya.</p>
            </div>
        </div>
    </div>

    {{-- Laboratorium unggulan --}}
    <div class="d-flex justify-content-between align-items-end mb-3">
        <h3 class="fw-bold mb-0">Laboratorium Tersedia</h3>
        <a href="{{ route('laboratorium.index') }}">Lihat semua <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="grid-lab mb-5">
        @forelse ($labs as $lab)
            <x-lab-card :lab="$lab" />
        @empty
            <div class="alert alert-light text-center" style="grid-column: 1 / -1">Belum ada laboratorium.</div>
        @endforelse
    </div>

    {{-- Cara memesan --}}
    <h3 class="fw-bold text-center mb-4">Cara Memesan</h3>
    <div class="grid-langkah mb-4">
        @foreach ([
            ['Daftar atau masuk ke akun.', 'bi-person-plus'],
            ['Pilih laboratorium dan cek jadwalnya.', 'bi-pc-display'],
            ['Isi form reservasi dan unggah lampiran bila perlu.', 'bi-pencil-square'],
            ['Tunggu persetujuan dari admin.', 'bi-patch-check'],
        ] as $i => [$teks, $ikon])
            <div class="card border-0 shadow-sm text-center h-100">
                <div class="card-body p-4">
                    <span class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center fw-bold mb-3"
                          style="width:44px; height:44px">{{ $i + 1 }}</span>
                    <div><i class="bi {{ $ikon }} fs-2 text-primary"></i></div>
                    <p class="mb-0 mt-2">{{ $teks }}</p>
                </div>
            </div>
        @endforeach
    </div>
@endsection