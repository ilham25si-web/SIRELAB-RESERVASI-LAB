@extends('layouts.app')

@section('judul', 'Dashboard')

@php
    $warna = ['menunggu' => 'warning', 'disetujui' => 'success', 'ditolak' => 'danger', 'dibatalkan' => 'secondary'];
@endphp

@section('isi')
    <div class="hero text-white rounded-4 p-4 p-md-5 mb-4 shadow">
        <h1 class="fw-bold">Halo, {{ auth()->user()->nama }}</h1>
        <p class="mb-4 opacity-75">Pesan laboratorium kampus dengan mudah dan pantau statusnya di sini.</p>
        <a class="btn btn-light fw-semibold" href="{{ route('laboratorium.index') }}">
            <i class="bi bi-calendar-plus"></i> Pesan Laboratorium
        </a>
    </div>

    <div class="row g-3 mb-4">
        @foreach ($warna as $s => $w)
            <div class="col-6 col-md-3">
                <div class="card border-0 border-start border-4 border-{{ $w }} shadow-sm kartu-hover h-100">
                    <div class="card-body">
                        <div class="fs-2 fw-bold">{{ $ringkas[$s] ?? 0 }}</div>
                        <div class="text-muted text-capitalize">{{ $s }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <h5 class="fw-bold mb-3">Reservasi Terbaru</h5>
    <div class="card border-0 shadow-sm">
        <div class="list-group list-group-flush">
            @forelse ($terbaru as $r)
                <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                    <div>
                        <div class="fw-semibold">{{ $r->laboratorium->nama_lab }}</div>
                        <small class="text-muted">
                            <i class="bi bi-clock"></i>
                            {{ $r->tanggal->format('d/m/Y') }}, {{ substr($r->jam_mulai, 0, 5) }}-{{ substr($r->jam_selesai, 0, 5) }}
                        </small>
                    </div>
                    <span class="badge rounded-pill text-bg-{{ $warna[$r->status] }}">{{ ucfirst($r->status) }}</span>
                </div>
            @empty
                <div class="list-group-item text-muted py-4 text-center">Belum ada reservasi.</div>
            @endforelse
        </div>
    </div>

    <div class="mt-3">
    <a class="btn btn-outline-primary" href="{{ route('reservasi.index') }}">
        Lihat semua reservasi <i class="bi bi-arrow-right"></i>
    </a>
</div>
@endsection