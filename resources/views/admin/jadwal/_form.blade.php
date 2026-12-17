@php $j = $jadwal ?? null; @endphp

<div class="row g-3">
    <div class="col-md-4">
        <div class="mb-3">
            <label for="hari" class="form-label">Hari</label>
            <select id="hari" name="hari" class="form-select @error('hari') is-invalid @enderror">
                @foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $h)
                    <option value="{{ $h }}" {{ old('hari', $j->hari ?? '') === $h ? 'selected' : '' }}>{{ $h }}</option>
                @endforeach
            </select>
            @error('hari') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>
    <div class="col-md-4">
        <x-input name="jam_mulai" label="Jam mulai" type="time" :value="$j ? substr($j->jam_mulai, 0, 5) : null" />
    </div>
    <div class="col-md-4">
        <x-input name="jam_selesai" label="Jam selesai" type="time" :value="$j ? substr($j->jam_selesai, 0, 5) : null" />
    </div>
    <div class="col-12">
        <x-input name="keterangan" label="Keterangan" :value="$j->keterangan ?? null" />
    </div>
</div>