@extends('layouts.app')

@section('judul', 'Edit Jadwal')

@section('isi')
    <div class="mx-auto" style="max-width:680px">
        <h2 class="fw-bold mb-3">Edit Jadwal</h2>

        <form method="POST" action="{{ route('admin.jadwal.update', $jadwal->id_jadwal) }}" class="card border-0 shadow-sm">
            @csrf
            @method('PUT')
            <div class="card-body p-4">
                @include('admin.jadwal._form')
            </div>
            <div class="px-4 pb-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Simpan perubahan</button>
                <a class="btn btn-outline-secondary" href="{{ route('admin.laboratorium.jadwal.index', $jadwal->id_lab) }}">Batal</a>
            </div>
        </form>
    </div>
@endsection