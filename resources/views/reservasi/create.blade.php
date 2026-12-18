@extends('layouts.app')

@section('judul', 'Reservasi ' . $laboratorium->nama_lab)

@section('isi')
    <div class="row g-4">
        {{-- Form --}}
        <div class="col-lg-8">
            <h2 class="fw-bold mb-3">Reservasi {{ $laboratorium->nama_lab }}</h2>

            <form method="POST" action="{{ route('reservasi.store', $laboratorium->id_lab) }}" enctype="multipart/form-data"
                  class="card border-0 shadow-sm">
                @csrf
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <x-input name="tanggal" label="Tanggal" type="date" min="{{ now()->toDateString() }}" />
                        </div>
                        <div class="col-md-4">
                            <x-input name="jam_mulai" label="Jam mulai" type="time" />
                        </div>
                        <div class="col-md-4">
                            <x-input name="jam_selesai" label="Jam selesai" type="time" />
                        </div>

                        <div class="col-12">
                            <label for="keperluan" class="form-label">Keperluan</label>
                            <textarea id="keperluan" name="keperluan" rows="3" placeholder="Contoh: praktikum Basis Data kelas 2 SI.C"
                                      class="form-control @error('keperluan') is-invalid @enderror">{{ old('keperluan') }}</textarea>
                            @error('keperluan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="jumlah_peserta" class="form-label">Jumlah peserta</label>
                            <input type="number" id="jumlah_peserta" name="jumlah_peserta" min="1" max="{{ $laboratorium->kapasitas }}"
                                   value="{{ old('jumlah_peserta') }}"
                                   class="form-control @error('jumlah_peserta') is-invalid @enderror">
                            <div class="form-text">Maksimal {{ $laboratorium->kapasitas }} orang.</div>
                            @error('jumlah_peserta') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label for="lampiran" class="form-label">Lampiran (boleh lebih dari satu)</label>
                            <input type="file" id="lampiran" name="lampiran[]" multiple accept=".pdf,.jpg,.jpeg,.png"
                                   class="form-control @error('lampiran.*') is-invalid @enderror">
                            <div class="form-text">Format PDF, JPG, atau PNG. Maksimal 2 MB per berkas.</div>
                            @error('lampiran.*') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
                <div class="px-4 pb-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-send"></i> Ajukan reservasi</button>
                    <a class="btn btn-outline-secondary" href="{{ route('laboratorium.show', $laboratorium->id_lab) }}">Batal</a>
                </div>
            </form>
        </div>

        {{-- Info lab --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm sticky-top" style="top:80px">
                <div class="card-body p-4">
                    <h6 class="text-uppercase text-muted small fw-bold mb-3">Laboratorium yang dipesan</h6>
                    <h5 class="fw-bold">{{ $laboratorium->nama_lab }}</h5>
                    <p class="text-muted small mb-2"><i class="bi bi-geo-alt"></i> {{ $laboratorium->lokasi }}</p>
                    <span class="badge text-bg-info mb-3"><i class="bi bi-people"></i> Kapasitas {{ $laboratorium->kapasitas }} orang</span>

                    @if ($laboratorium->fasilitas->isNotEmpty())
                        <div class="small fw-semibold mb-1">Fasilitas</div>
                        <div class="d-flex flex-wrap gap-1 mb-3">
                            @foreach ($laboratorium->fasilitas as $f)
                                <span class="badge text-bg-light border">{{ $f->nama_fasilitas }}</span>
                            @endforeach
                        </div>
                    @endif

                    <div class="alert alert-light border small mb-0">
                        <i class="bi bi-info-circle"></i>
                        Pastikan waktu tidak bentrok dengan jadwal tetap lab.
                        <a href="{{ route('laboratorium.show', $laboratorium->id_lab) }}">Lihat jadwal</a>.
                        Reservasi akan diproses admin dan statusnya bisa dipantau di Riwayat Reservasi.
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection