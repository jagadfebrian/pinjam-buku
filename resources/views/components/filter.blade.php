{{-- Kartu "Filter Data" dengan tombol Reset filter dan jumlah filter aktif --}}
@props(['kunci' => [], 'reset' => null, 'judul' => 'Filter Data'])
@php
    $aktif = collect($kunci)->filter(fn ($k) => filled(request($k)))->count();
@endphp
<form method="GET" class="filter-card" data-filter>
    <div class="d-flex justify-content-between align-items-center mb-2">
        <div class="judul-filter"><i class="bi bi-funnel me-1 text-tema"></i> {{ $judul }}</div>
        <a @if($aktif) href="{{ $reset ?? url()->current() }}" @else aria-disabled="true" tabindex="-1" @endif
           class="btn btn-reset {{ $aktif ? '' : 'disabled' }}" data-reset title="Kosongkan semua filter">
            <i class="bi bi-arrow-counterclockwise"></i> Reset filter @if($aktif)<span class="jumlah">{{ $aktif }}</span>@endif
        </a>
    </div>
    <div class="row g-3 align-items-end">
        {{ $slot }}
    </div>
</form>
