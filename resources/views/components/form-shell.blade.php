{{-- Pembungkus form: tampil sebagai modal saat dimuat lewat AJAX, atau halaman penuh jika dibuka langsung --}}
@props(['judul', 'eyebrow' => null, 'kembali' => null, 'lebar' => '760px'])
@if(request()->ajax())
    <div class="modal-header">
        <div>
            @if($eyebrow)<div class="small fw-bold text-tema text-uppercase" style="letter-spacing:.12em; font-size:.7rem">{{ $eyebrow }}</div>@endif
            <h5 class="modal-title">{{ $judul }}</h5>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
    </div>
    <div class="modal-body">{{ $slot }}</div>
@else
    <x-page-header :judul="$judul" :eyebrow="$eyebrow" :kembali="$kembali" />
    <div class="kartu p-3 p-md-4" style="max-width: {{ $lebar }}">{{ $slot }}</div>
@endif
