@php
    // Saat tambah, $laboratorium tidak ada; saat edit, berisi data lab
    $lab = $laboratorium ?? null;
    $statusDipilih = old('status', $lab?->status ?? 'aktif');
@endphp

<div class="row g-3">
    <div class="col-md-6">
        <x-input name="nama_lab" label="Nama lab" :value="$lab?->nama_lab" />
    </div>
    <div class="col-md-6">
        <x-input name="lokasi" label="Lokasi" :value="$lab?->lokasi" />
    </div>
    <div class="col-md-6">
        <x-input name="kapasitas" label="Kapasitas" type="number" min="1" :value="$lab?->kapasitas" />
    </div>

    <div class="col-md-6">
        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
                @foreach (['aktif', 'nonaktif'] as $s)
                    <option value="{{ $s }}" {{ $statusDipilih === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
            @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="col-12">
        <label for="deskripsi" class="form-label">Deskripsi</label>
        <textarea id="deskripsi" name="deskripsi" rows="3"
                  class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $lab?->deskripsi) }}</textarea>
        @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label for="foto" class="form-label">Foto (opsional, maks 2 MB)</label>
        @if ($lab?->foto)
            <div class="mb-2">
                <img src="{{ asset('storage/' . $lab->foto) }}" alt="Foto saat ini" class="rounded border"
                     style="max-height:140px">
                <div class="form-text">Foto saat ini. Pilih berkas baru hanya jika ingin menggantinya.</div>
            </div>
        @endif
        <input type="file" id="foto" name="foto" accept="image/*"
               class="form-control @error('foto') is-invalid @enderror">
        @error('foto') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>