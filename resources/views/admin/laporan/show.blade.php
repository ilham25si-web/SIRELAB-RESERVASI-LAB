@extends('layouts.app')

@section('judul', 'Detail Laporan')

@php
    $warna = ['menunggu' => 'warning', 'disetujui' => 'success', 'ditolak' => 'danger', 'dibatalkan' => 'secondary'];
@endphp

@section('isi')
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
        <div>
            <h2 class="fw-bold mb-1">Laporan Reservasi</h2>
            <div class="text-muted">
                Periode {{ $laporan->periode_awal->format('d/m/Y') }} - {{ $laporan->periode_akhir->format('d/m/Y') }}<br>
                Dicetak {{ $laporan->tanggal_cetak->format('d/m/Y H:i') }}
            </div>
        </div>
        <div class="d-flex gap-2 no-print">
            <a class="btn btn-outline-secondary" href="{{ route('admin.laporan.index') }}">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
            <button type="button" class="btn btn-primary" onclick="window.print()">
                <i class="bi bi-printer"></i> Cetak
            </button>
        </div>
    </div>

    <div class="d-flex flex-wrap gap-3 mb-4">
        <div class="card border-0 border-start border-4 border-primary shadow-sm flex-fill" style="min-width:150px">
            <div class="card-body py-3">
                <div class="fs-3 fw-bold">{{ $reservasi->count() }}</div>
                <div class="text-muted small">Total</div>
            </div>
        </div>
        @foreach ($warna as $s => $w)
            <div class="card border-0 border-start border-4 border-{{ $w }} shadow-sm flex-fill" style="min-width:150px">
                <div class="card-body py-3">
                    <div class="fs-3 fw-bold">{{ $rekap[$s] ?? 0 }}</div>
                    <div class="text-muted small">{{ ucfirst($s) }}</div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr><th>Tanggal</th><th>Jam</th><th>Lab</th><th>Pemesan</th><th>Keperluan</th><th>Status</th></tr>
                </thead>
                <tbody>
                    @forelse ($reservasi as $r)
                        <tr>
                            <td>{{ $r->tanggal->format('d/m/Y') }}</td>
                            <td>{{ substr($r->jam_mulai, 0, 5) }} - {{ substr($r->jam_selesai, 0, 5) }}</td>
                            <td>{{ $r->laboratorium->nama_lab }}</td>
                            <td>{{ $r->user->nama }}</td>
                            <td>{{ $r->keperluan }}</td>
                            <td><x-status :status="$r->status" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada reservasi pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection