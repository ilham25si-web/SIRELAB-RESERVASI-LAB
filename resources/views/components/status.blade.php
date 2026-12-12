@props(['status'])
@php
    $warna = ['menunggu' => 'warning', 'disetujui' => 'success', 'ditolak' => 'danger', 'dibatalkan' => 'secondary'];
@endphp
<span class="badge rounded-pill text-bg-{{ $warna[$status] ?? 'light' }}">{{ ucfirst($status) }}</span>