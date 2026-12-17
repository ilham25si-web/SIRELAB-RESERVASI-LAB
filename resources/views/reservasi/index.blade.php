@extends('layouts.app')

@section('judul', 'Reservasi Saya')

@section('isi')
    <h2 class="fw-bold mb-3">Reservasi Saya</h2>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Tanggal</th>
                        <th>Laboratorium</th>
                        <th>Jam</th>
                        <th>Status</th>
                        <th>Lampiran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reservasi as $r)
                        <tr>
                            <td>{{ $r->tanggal->format('d/m/Y') }}</td>
                            <td>{{ $r->laboratorium->nama_lab }}</td>
                            <td>{{ substr($r->jam_mulai, 0, 5) }} - {{ substr($r->jam_selesai, 0, 5) }}</td>
                            <td><x-status :status="$r->status" /></td>
                            <td>
                                @forelse ($r->lampiran as $l)
                                    <a class="d-block small text-decoration-none" href="{{ asset('storage/' . $l->path) }}" target="_blank">
                                        <i class="bi bi-paperclip"></i> {{ $l->nama_asli }}
                                    </a>
                                @empty
                                    <span class="text-muted">-</span>
                                @endforelse
                            </td>
                            <td>
                                @if ($r->status === 'menunggu')
                                    <form method="POST" action="{{ route('reservasi.batal', $r->id_reservasi) }}"
                                          data-konfirmasi="Reservasi ini akan dibatalkan. Lanjutkan?" data-tombol="Ya, batalkan"
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Batalkan</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada reservasi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $reservasi->links() }}</div>
@endsection