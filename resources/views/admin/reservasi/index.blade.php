@extends('layouts.app')

@section('judul', 'Kelola Reservasi')

@section('isi')
    <h2 class="fw-bold mb-3">Kelola Reservasi</h2>

    <form method="GET" action="{{ route('admin.reservasi.index') }}" class="card border-0 shadow-sm p-3 mb-4">
        <div class="row g-2">
            <div class="col-md-5">
                <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari pemohon atau lab">
            </div>
            <div class="col-md-4">
                <select name="status" class="form-select">
                    <option value="">Semua status</option>
                    @foreach (['menunggu', 'disetujui', 'ditolak', 'dibatalkan'] as $s)
                        <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-grid">
                <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Cari</button>
            </div>
        </div>
    </form>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Tanggal</th>
                        <th>Pemohon</th>
                        <th>Laboratorium</th>
                        <th>Jam</th>
                        <th>Peserta</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reservasi as $r)
                        <tr>
                            <td>{{ $r->tanggal->format('d/m/Y') }}</td>
                            <td>{{ $r->user->nama }}</td>
                            <td>{{ $r->laboratorium->nama_lab }}</td>
                            <td>{{ substr($r->jam_mulai, 0, 5) }} - {{ substr($r->jam_selesai, 0, 5) }}</td>
                            <td>{{ $r->jumlah_peserta }}</td>
                            <td>
                                <x-status :status="$r->status" />
                                @if ($r->status === 'ditolak' && $r->catatan_admin)
                                    <small class="d-block text-muted mt-1">{{ $r->catatan_admin }}</small>
                                @endif
                            </td>
                            <td>
                                @if ($r->status === 'menunggu')
                                    <div class="d-flex gap-1">
                                        <form method="POST" action="{{ route('admin.reservasi.setujui', $r->id_reservasi) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-success">Setujui</button>
                                        </form>
                                        <button type="button" class="btn btn-sm btn-outline-danger"
                                                data-bs-toggle="modal" data-bs-target="#tolak{{ $r->id_reservasi }}">
                                            Tolak
                                        </button>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">Tidak ada reservasi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $reservasi->links() }}</div>

    {{-- Kotak dialog tolak: satu per reservasi yang masih menunggu, diletakkan di luar tabel --}}
    @foreach ($reservasi as $r)
        @if ($r->status === 'menunggu')
            <div class="modal fade" id="tolak{{ $r->id_reservasi }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <form method="POST" action="{{ route('admin.reservasi.tolak', $r->id_reservasi) }}" class="modal-content">
                        @csrf
                        @method('PATCH')
                        <div class="modal-header">
                            <h5 class="modal-title">Tolak reservasi</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <p class="text-muted small mb-3">
                                {{ $r->user->nama }} · {{ $r->laboratorium->nama_lab }} · {{ $r->tanggal->format('d/m/Y') }}
                            </p>
                            <label for="catatan{{ $r->id_reservasi }}" class="form-label">Alasan penolakan</label>
                            <textarea id="catatan{{ $r->id_reservasi }}" name="catatan_admin" rows="3"
                                      class="form-control" placeholder="Tuliskan alasan penolakan" required></textarea>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-danger">Tolak reservasi</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    @endforeach
@endsection