@extends('layouts.app')

@section('judul', 'Dashboard Admin')

@php
    $stat = [
        ['Menunggu persetujuan', $menunggu,       'warning', 'bi-hourglass-split'],
        ['Total reservasi',      $totalReservasi, 'primary', 'bi-journal-check'],
        ['Laboratorium aktif',   $labAktif,       'success', 'bi-pc-display'],
        ['Pengguna terdaftar',   $totalPengguna,  'info',    'bi-people'],
    ];
    $pintasan = [
        ['Kelola Reservasi',   'admin.reservasi.index',   'bi-calendar-check'],
        ['Kelola Laboratorium', 'admin.laboratorium.index', 'bi-pc-display'],
        ['Kelola Fasilitas',   'admin.fasilitas.index',   'bi-tools'],
        ['Laporan',            'admin.laporan.index',     'bi-file-earmark-bar-graph'],
    ];
@endphp

@section('isi')
    <div class="hero text-white rounded-4 p-4 p-md-5 mb-4 shadow">
        <h1 class="fw-bold">Dashboard Admin</h1>
        <p class="mb-0 opacity-75">
            Halo, {{ auth()->user()->nama }}.
            @if ($menunggu > 0)
                Ada <strong>{{ $menunggu }}</strong> reservasi yang menunggu persetujuan.
            @else
                Semua reservasi sudah diproses.
            @endif
        </p>
    </div>

    <div class="row g-3 mb-4">
        @foreach ($stat as [$label, $angka, $warna, $ikon])
            <div class="col-6 col-lg-3">
                <div class="card border-0 border-start border-4 border-{{ $warna }} shadow-sm kartu-hover h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fs-2 fw-bold">{{ $angka }}</div>
                            <div class="text-muted small">{{ $label }}</div>
                        </div>
                        <i class="bi {{ $ikon }} fs-1 text-{{ $warna }} opacity-50"></i>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <h5 class="fw-bold mb-3">Perlu Diproses</h5>
            <div class="card border-0 shadow-sm">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr><th>Pemohon</th><th>Laboratorium</th><th>Waktu</th></tr>
                        </thead>
                        <tbody>
                            @forelse ($perluDiproses as $r)
                                <tr>
                                    <td>{{ $r->user?->nama ?? '-' }}</td>
                                    <td>{{ $r->laboratorium->nama_lab }}</td>
                                    <td>
                                        {{ $r->tanggal->format('d/m/Y') }}<br>
                                        <small class="text-muted">{{ substr($r->jam_mulai, 0, 5) }} - {{ substr($r->jam_selesai, 0, 5) }}</small>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted py-4">Tidak ada reservasi yang menunggu.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="mt-3">
                <a class="btn btn-outline-primary" href="{{ route('admin.reservasi.index') }}">
                    Proses di halaman Reservasi <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-4">
            <h5 class="fw-bold mb-3">Pintasan</h5>
            <div class="d-grid gap-2">
                @foreach ($pintasan as [$nama, $rute, $ikon])
                    <a href="{{ route($rute) }}" class="card border-0 shadow-sm kartu-hover text-decoration-none text-dark">
                        <div class="card-body py-3"><i class="bi {{ $ikon }} text-primary me-2"></i> {{ $nama }}</div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
@endsection