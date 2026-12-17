@props(['judul', 'eyebrow' => null, 'kembali' => null, 'sub' => null])
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div class="d-flex align-items-center gap-3 min-w-0">
            @if($kembali)
                <a href="{{ $kembali }}" class="btn btn-kembali"><i class="bi bi-arrow-left"></i> Kembali</a>
            @endif
            <div class="min-w-0">
                @if($eyebrow)<div class="eyebrow">{{ $eyebrow }}</div>@endif
                <h1>{{ $judul }}</h1>
                @if($sub)<div class="sub">{{ $sub }}</div>@endif
            </div>
        </div>
        @if(trim($slot) !== '')
            <div class="d-flex gap-2 flex-wrap">{{ $slot }}</div>
        @endif
    </div>
</div>
