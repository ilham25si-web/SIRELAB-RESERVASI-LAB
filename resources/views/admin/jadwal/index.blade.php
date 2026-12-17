@extends('layouts.app')

@section('judul', 'Jadwal Laboratorium')

@section('isi')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h2 class="fw-bold mb-0">Jadwal {{ $laboratorium->nama_lab }}</h2>
            <small class="text-muted">Jadwal tetap mingguan yang tidak bisa dipesan.</small>
        </div>
        <div class="d-flex gap-2">
            <a class="btn btn-outline-secondary" href="{{ route('admin.laboratorium.index') }}">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
            <a class="btn btn-primary" href="{{ route('admin.laboratorium.jadwal.create', $laboratorium->id_lab) }}">
                <i class="bi bi-plus-lg"></i> Tambah Jadwal
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr><th>Hari</th><th>Jam</th><th>Keterangan</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse ($jadwal as $j)
                        <tr>
                            <td><span class="badge text-bg-primary">{{ $j->hari }}</span></td>
                            <td>{{ substr($j->jam_mulai, 0, 5) }} - {{ substr($j->jam_selesai, 0, 5) }}</td>
                            <td>{{ $j->keterangan ?? '-' }}</td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.jadwal.edit', $j->id_jadwal) }}">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <form method="POST" action="{{ route('admin.jadwal.destroy', $j->id_jadwal) }}"
                                          data-konfirmasi="Jadwal ini akan dihapus. Lanjutkan?" data-tombol="Ya, hapus"
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">Belum ada jadwal tetap.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection