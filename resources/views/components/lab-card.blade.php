@props(['lab', 'deskripsi' => false])

<div class="card h-100 border-0 shadow-sm kartu-hover">
    @if ($lab->foto)
        <img src="{{ asset('storage/' . $lab->foto) }}" alt="{{ $lab->nama_lab }}"
             class="card-img-top" style="height:180px; object-fit:cover">
    @else
        <div class="hero d-flex align-items-center justify-content-center text-white rounded-top" style="height:180px">
            <i class="bi bi-pc-display fs-1"></i>
        </div>
    @endif

    <div class="card-body d-flex flex-column">
        <h5 class="card-title fw-bold">{{ $lab->nama_lab }}</h5>
        <p class="text-muted small mb-2"><i class="bi bi-geo-alt"></i> {{ $lab->lokasi }}</p>
        <span class="badge text-bg-info align-self-start mb-2">
            <i class="bi bi-people"></i> {{ $lab->kapasitas }} orang
        </span>

        @if ($deskripsi)
            <p class="card-text text-secondary">{{ $lab->deskripsi }}</p>
        @endif

        <a href="{{ route('laboratorium.show', $lab) }}" class="btn btn-outline-primary mt-auto">Lihat detail</a>
    </div>
</div>