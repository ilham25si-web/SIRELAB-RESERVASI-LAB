@extends('layouts.app')

@section('judul', 'Laporan Reservasi')

@section('isi')
    <h2 class="fw-bold mb-3">Laporan Reservasi</h2>

    <form method="POST" action="{{ route('admin.laporan.buat') }}" class="card border-0 shadow-sm p-3 mb-4">
        @csrf
        <div class="row g-3 align-items-start">
            <div class="col-md-4">
                <label for="periode_awal" class="form-label">Dari</label>
                <input type="date" id="periode_awal" name="periode_awal" value="{{ old('periode_awal') }}"
                       class="form-control @error('periode_awal') is-invalid @enderror">
                @error('periode_awal') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4">
                <label for="periode_akhir" class="form-label">Sampai</label>
                <input type="date" id="periode_akhir" name="periode_akhir" value="{{ old('periode_akhir') }}"
                       class="form-control @error('periode_akhir') is-invalid @enderror">
                @error('periode_akhir') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4 d-grid" style="padding-top:2rem">
                <button type="submit" class="btn btn-primary"><i class="bi bi-file-earmark-bar-graph"></i> Buat laporan</button>
            </div>
        </div>
    </form>

    <h5 class="fw-bold mb-3">Riwayat laporan</h5>
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr><th>Periode</th><th>Dibuat oleh</th><th>Tanggal cetak</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse ($riwayat as $r)
                        <tr>
                            <td>{{ $r->periode_awal->format('d/m/Y') }} - {{ $r->periode_akhir->format('d/m/Y') }}</td>
                            <td>{{ $r->user->nama ?? '-' }}</td>
                            <td>{{ $r->tanggal_cetak->format('d/m/Y H:i') }}</td>
                            <td>
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.laporan.show', $r->id_laporan) }}">
                                    <i class="bi bi-eye"></i> Lihat
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">Belum ada laporan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $riwayat->links() }}</div>
@endsection