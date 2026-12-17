@php $fs = $fasilitas ?? null; @endphp

<x-input name="nama_fasilitas" label="Nama fasilitas" :value="$fs->nama_fasilitas ?? null" />

<div class="mb-3">
    <label for="deskripsi" class="form-label">Deskripsi</label>
    <textarea id="deskripsi" name="deskripsi" rows="3"
              class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $fs->deskripsi ?? '') }}</textarea>
    @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>