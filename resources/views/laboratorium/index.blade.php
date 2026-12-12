@extends('layouts.app')

@section('judul', 'Daftar Laboratorium')

@section('isi')
    <h2 class="fw-bold mb-3">Daftar Laboratorium</h2>

    <form method="GET" action="{{ route('laboratorium.index') }}" class="card border-0 shadow-sm p-3 mb-4">
        <div class="row g-2">
            <div class="col-md-5">
                <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama lab">
            </div>
            <div class="col-md-4">
                <input type="number" name="kapasitas" value="{{ request('kapasitas') }}" class="form-control" placeholder="Kapasitas minimal">
            </div>
            <div class="col-md-3 d-grid">
                <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i> Cari</button>
            </div>
        </div>
    </form>

    <div class="grid-lab">
        @forelse ($labs as $lab)
            <x-lab-card :lab="$lab" :deskripsi="true" />
        @empty
            <div class="alert alert-light text-center" style="grid-column: 1 / -1">Tidak ada laboratorium yang cocok.</div>
        @endforelse
    </div>

    <div class="mt-4">{{ $labs->links() }}</div>
@endsection