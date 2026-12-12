@extends('layouts.app')

@section('judul', $laboratorium->nama_lab)

@section('isi')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('laboratorium.index') }}">Laboratorium</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $laboratorium->nama_lab }}</li>
        </ol>
    </nav>

    <div class="row g-4">
        <div class="col-lg-8">
            {{-- Kartu utama: foto, nama, lokasi, kapasitas, deskripsi --}}
            <div class="card border-0 shadow-sm overflow-hidden mb-4">
                @if ($laboratorium->foto)
                    <img src="{{ asset('storage/' . $laboratorium->foto) }}" alt="{{ $laboratorium->nama_lab }}"
                         style="height:280px; object-fit:cover" class="w-100">
                @else
                    <div class="hero d-flex align-items-center justify-content-center text-white" style="height:200px">
                        <i class="bi bi-pc-display" style="font-size:4rem"></i>
                    </div>
                @endif
                <div class="card-body p-4">
                    <h2 class="fw-bold">{{ $laboratorium->nama_lab }}</h2>
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <span class="badge text-bg-light border"><i class="bi bi-geo-alt"></i> {{ $laboratorium->lokasi }}</span>
                        <span class="badge text-bg-info"><i class="bi bi-people"></i> Kapasitas {{ $laboratorium->kapasitas }} orang</span>
                    </div>
                    <p class="text-secondary mb-0">{{ $laboratorium->deskripsi }}</p>
                </div>
            </div>

            {{-- Fasilitas --}}
            <h5 class="fw-bold mb-3">Fasilitas</h5>
            <div class="card border-0 shadow-sm mb-4">
                <ul class="list-group list-group-flush">
                    @forelse ($laboratorium->fasilitas as $f)
                        <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                            <span>
                                <i class="bi bi-check2-circle text-success me-2"></i>{{ $f->nama_fasilitas }}
                                <span class="text-muted">· {{ $f->pivot->jumlah }} unit</span>
                            </span>
                            <span class="badge rounded-pill text-bg-{{ $f->pivot->kondisi === 'baik' ? 'success' : 'danger' }}">
                                {{ ucfirst($f->pivot->kondisi) }}
                            </span>
                        </li>
                    @empty
                        <li class="list-group-item text-muted py-3">Belum ada data fasilitas.</li>
                    @endforelse
                </ul>
            </div>

            {{-- Jadwal tetap --}}
            <h5 class="fw-bold mb-3">Jadwal Tetap</h5>
            <div class="card border-0 shadow-sm">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr><th>Hari</th><th>Jam</th><th>Keterangan</th></tr>
                        </thead>
                        <tbody>
                            @forelse ($laboratorium->jadwal as $j)
                                <tr>
                                    <td>{{ $j->hari }}</td>
                                    <td>{{ substr($j->jam_mulai, 0, 5) }} - {{ substr($j->jam_selesai, 0, 5) }}</td>
                                    <td>{{ $j->keterangan }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted py-3">Tidak ada jadwal tetap.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Kartu aksi di sisi kanan, ikut menempel saat halaman digulir --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm sticky-top" style="top:80px">
                <div class="card-body p-4">
                    <h5 class="fw-bold">Ingin menggunakan lab ini?</h5>
                    <p class="text-muted small">Ajukan reservasi dan pantau statusnya di menu Riwayat Reservasi.</p>

                    @auth
                        @if (auth()->user()->role === 'pengguna')
                            <a class="btn btn-primary btn-lg w-100" href="{{ route('reservasi.create', $laboratorium->id_lab) }}">
                                <i class="bi bi-calendar-plus"></i> Reservasi lab ini
                            </a>
                        @else
                            <div class="alert alert-secondary small mb-0">Akun admin tidak dapat membuat reservasi.</div>
                        @endif
                    @else
                        <a class="btn btn-primary btn-lg w-100" href="{{ route('login') }}">
                            <i class="bi bi-box-arrow-in-right"></i> Masuk untuk reservasi
                        </a>
                    @endauth

                    <a class="btn btn-outline-secondary w-100 mt-2" href="{{ route('laboratorium.index') }}">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection