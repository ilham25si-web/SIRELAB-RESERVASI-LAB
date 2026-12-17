@extends('layouts.app')

@section('judul', 'Tambah Jadwal')

@section('isi')
    <div class="mx-auto" style="max-width:680px">
        <h2 class="fw-bold mb-1">Tambah Jadwal</h2>
        <p class="text-muted mb-3">{{ $laboratorium->nama_lab }}</p>

        <form method="POST" action="{{ route('admin.laboratorium.jadwal.store', $laboratorium->id_lab) }}"
              class="card border-0 shadow-sm">
            @csrf
            <div class="card-body p-4">
                @include('admin.jadwal._form')
            </div>
            <div class="px-4 pb-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Simpan</button>
                <a class="btn btn-outline-secondary" href="{{ route('admin.laboratorium.jadwal.index', $laboratorium->id_lab) }}">Batal</a>
            </div>
        </form>
    </div>
@endsection