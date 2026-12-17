@extends('layouts.app')

@section('judul', 'Kelola Fasilitas')

@section('isi')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold mb-0">Kelola Fasilitas</h2>
        <a class="btn btn-primary" href="{{ route('admin.fasilitas.create') }}">
            <i class="bi bi-plus-lg"></i> Tambah Fasilitas
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr><th>Nama</th><th>Deskripsi</th><th style="width:200px">Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse ($fasilitas as $f)
                        <tr>
                            <td class="fw-semibold">{{ $f->nama_fasilitas }}</td>
                            <td class="text-secondary">{{ $f->deskripsi ?? '-' }}</td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.fasilitas.edit', $f->id_fasilitas) }}">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <form method="POST" action="{{ route('admin.fasilitas.destroy', $f->id_fasilitas) }}"
                                          data-konfirmasi="Fasilitas ini akan dihapus. Lanjutkan?" data-tombol="Ya, hapus"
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
                        <tr><td colspan="3" class="text-center text-muted py-4">Belum ada fasilitas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $fasilitas->links() }}</div>
@endsection