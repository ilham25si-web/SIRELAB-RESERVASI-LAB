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
    <div class="d-flex flex-wrap align-items-center gap-3 mb-3">
        <h3 class="fw-bold mb-0">Laboratorium Tersedia</h3>
            <a class="btn btn-outline-primary btn-sm rounded-pill px-3" href="{{ route('laboratorium.index') }}">Lihat semua <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="grid-lab mb-5">
        @forelse ($labs as $lab)
            <x-lab-card :lab="$lab" />
        @empty
            <div class="alert alert-light text-center" style="grid-column: 1 / -1">Belum ada laboratorium.</div>
        @endforelse
            </div>

    {{-- Cara memesan --}}
    <h3 class="fw-bold mb-3">Cara Memesan</h3>
    <div class="grid-langkah mb-5">
        @foreach ([
            ['1', 'Masuk atau Daftar', 'Buat akun atau masuk dengan akun yang sudah ada.'],
            ['2', 'Pilih Laboratorium', 'Lihat fasilitas dan jadwal tiap laboratorium.'],
            ['3', 'Ajukan Reservasi', 'Isi tanggal, jam, keperluan, dan lampiran bila ada.'],
            ['4', 'Tunggu Persetujuan', 'Pantau status reservasimu di menu Riwayat Reservasi.'],
        ] as [$no, $judul, $isi])
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4 text-center">
                    <div class="rounded-circle bg-primary text-white fw-bold d-inline-flex align-items-center justify-content-center mb-3" style="width:48px;height:48px">{{ $no }}</div>
                    <h5 class="fw-bold">{{ $judul }}</h5>
                    <p class="text-muted mb-0">{{ $isi }}</p>
                </div>
            </div>
        @endforeach
    </div>
@endsection