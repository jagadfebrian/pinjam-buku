@extends('layouts.app')
@section('judul', 'Pinjaman Saya')
@section('konten')
<x-page-header eyebrow="Dashboard Anggota" judul="Pinjaman Saya" :sub="'Halo, '.auth()->user()->name.'! Berikut buku yang sedang Anda pinjam.'">
    <a href="{{ route('katalog.index') }}" class="btn btn-outline-primary"><i class="bi bi-search me-1"></i> Cari Buku</a>
</x-page-header>

@if($pengingat->isNotEmpty())
    @php($terlambat = $pengingat->filter(fn ($p) => $p->sisa_hari < 0))
    @php($terdekat = $pengingat->first())
    <div class="alert {{ $terlambat->isNotEmpty() ? 'alert-danger' : 'alert-warning' }} d-flex gap-3 align-items-start">
        <i class="bi bi-exclamation-triangle-fill fs-4"></i><div>
        <div class="fw-bold">
            @if($terlambat->isNotEmpty())
                Pengingat: {{ $terlambat->count() }} buku sudah terlambat dikembalikan.
            @else
                Pengingat: {{ $pengingat->count() }} buku {{ strtolower($terdekat->status_teks) }} ({{ tgl($terdekat->tanggal_jatuh_tempo) }}).
            @endif
        </div>
        <div>
            @if($terlambat->isNotEmpty())
                Segera kembalikan ke perpustakaan. Denda berjalan {{ rupiah(config('perpustakaan.denda_per_hari')) }} per hari per buku.
            @else
                Kembalikan atau perpanjang sebelum jatuh tempo agar tidak terkena denda {{ rupiah(config('perpustakaan.denda_per_hari')) }} per hari.
            @endif
        </div>
    </div></div>
@endif

<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="widget">
        <div class="d-flex justify-content-between"><div class="label">Pinjaman Aktif</div><span class="ikon"><i class="bi bi-book"></i></span></div>
        <div class="nilai">{{ $ringkasan['aktif'] }} / {{ $ringkasan['maks'] }}</div>
    </div></div>
    <div class="col-md-4"><div class="widget">
        <div class="d-flex justify-content-between"><div class="label">Jatuh Tempo Terdekat</div><span class="ikon"><i class="bi bi-calendar-event"></i></span></div>
        <div class="nilai">{{ $ringkasan['jatuh_tempo_terdekat'] ? tgl($ringkasan['jatuh_tempo_terdekat']) : '-' }}</div>
    </div></div>
    <div class="col-md-4"><div class="widget {{ $ringkasan['denda_belum_lunas'] > 0 ? 'bahaya' : '' }}">
        <div class="d-flex justify-content-between"><div class="label">Denda Belum Lunas</div><span class="ikon"><i class="bi bi-cash-coin"></i></span></div>
        <div class="nilai {{ $ringkasan['denda_belum_lunas'] > 0 ? 'text-danger' : '' }}">{{ rupiah($ringkasan['denda_belum_lunas']) }}</div>
        @if($ringkasan['denda_belum_lunas'] > 0)<div class="ket">Bayar di meja layanan perpustakaan.</div>@endif
    </div></div>
</div>

<div class="kartu p-3">
    <h2 class="judul-kartu mb-3">Pinjaman Aktif</h2>
    <div class="tabel-wrap"><div class="table-responsive">
        <table class="table">
            <thead><tr><th>Judul Buku</th><th>Kode Eksemplar</th><th>Tgl Pinjam</th><th>Jatuh Tempo</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse($aktif as $p)
                <tr>
                    <td>{{ $p->eksemplar->buku->judul }}</td>
                    <td><code>{{ $p->eksemplar->kode_eksemplar }}</code></td>
                    <td class="text-nowrap">{{ tgl($p->tanggal_pinjam) }}</td>
                    <td class="text-nowrap">{{ tgl($p->tanggal_jatuh_tempo) }}</td>
                    <td><span class="pill pill-{{ $p->status_warna }}">{{ $p->status_teks }}</span></td>
                    <td>
                        @if($p->alasan_tidak_bisa_perpanjang)
                            <button class="btn btn-sm btn-outline-secondary" disabled>Perpanjang</button>
                            <div class="small text-muted mt-1">{{ $p->alasan_tidak_bisa_perpanjang }}</div>
                        @else
                            <form method="POST" action="{{ route('pinjaman-saya.perpanjang', $p) }}" data-konfirmasi="Perpanjang pinjaman ini {{ config('perpustakaan.lama_perpanjangan_hari') }} hari? Jatuh tempo baru: {{ tgl($p->tanggal_jatuh_tempo->copy()->addDays(config('perpustakaan.lama_perpanjangan_hari'))) }}">
                                @csrf
                                <button class="btn btn-sm btn-primary"><i class="bi bi-calendar-plus me-1"></i>Perpanjang</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="kosong"><i class="bi bi-book"></i>Anda sedang tidak meminjam buku. <a href="{{ route('katalog.index') }}">Cari buku di katalog</a>.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div></div>
<div class="small text-muted mt-3"><i class="bi bi-info-circle me-1"></i>
    Perpanjangan bisa dilakukan {{ config('perpustakaan.maks_perpanjangan') }}x per pinjaman (+{{ config('perpustakaan.lama_perpanjangan_hari') }} hari), sebelum atau tepat pada tanggal jatuh tempo, selama tidak ada pinjaman terlambat atau denda belum lunas.
</div>
</div>
@endsection
