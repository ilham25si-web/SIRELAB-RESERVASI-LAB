@extends('layouts.app')

@section('judul', 'Kelola Laboratorium')

@section('isi')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold mb-0">Kelola Laboratorium</h2>
        <a class="btn btn-primary" href="{{ route('admin.laboratorium.create') }}">
            <i class="bi bi-plus-lg"></i> Tambah Laboratorium
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width:90px">Foto</th>
                        <th>Nama</th>
                        <th>Lokasi</th>
                        <th>Kapasitas</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($labs as $l)
                        <tr>
                            <td>
                                @if ($l->foto)
                                    <img src="{{ asset('storage/' . $l->foto) }}" alt="{{ $l->nama_lab }}"
                                         class="rounded" style="width:72px; height:52px; object-fit:cover">
                                @else
                                    <div class="rounded bg-light text-muted d-flex align-items-center justify-content-center"
                                         style="width:72px; height:52px"><i class="bi bi-image fs-4"></i></div>
                                @endif
                            </td>
                            <td class="fw-semibold">{{ $l->nama_lab }}</td>
                            <td>{{ $l->lokasi }}</td>
                            <td>{{ $l->kapasitas }} orang</td>
                            <td>
                                <span class="badge rounded-pill text-bg-{{ $l->status === 'aktif' ? 'success' : 'secondary' }}">
                                    {{ ucfirst($l->status) }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex flex-wrap gap-1">
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.laboratorium.edit', $l->id_lab) }}">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.laboratorium.fasilitas', $l->id_lab) }}">
                                        <i class="bi bi-tools"></i> Fasilitas
                                    </a>
                                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.laboratorium.jadwal.index', $l->id_lab) }}">
                                        <i class="bi bi-calendar-week"></i> Jadwal
                                    </a>
                                    <form method="POST" action="{{ route('admin.laboratorium.destroy', $l->id_lab) }}"
                                         data-konfirmasi="Laboratorium ini akan dihapus. Lanjutkan?" data-tombol="Ya, hapus"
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
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada laboratorium.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $labs->links() }}</div>
@endsection