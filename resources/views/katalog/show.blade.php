@extends('layouts.app')
@section('judul', $buku->judul)
@section('konten')
<x-page-header eyebrow="Katalog Buku" :judul="$buku->judul" :sub="$buku->penulis" :kembali="url()->previous() === url()->current() ? route('katalog.index') : url()->previous()" />
<div class="kartu p-3 p-md-4 mb-3">
    <div class="d-flex gap-4 flex-wrap">
        @if($buku->sampul_url)
            <img src="{{ $buku->sampul_url }}" class="sampul sampul-besar" alt="Sampul">
        @else
            <div class="sampul sampul-besar"><i class="bi bi-book"></i></div>
        @endif
        <div class="flex-grow-1" style="max-width: 680px">
            <table class="table table-sm table-borderless mb-3">
                <tr><th style="width:140px">Penerbit</th><td>{{ $buku->penerbit }}</td></tr>
                <tr><th>Tahun Terbit</th><td>{{ $buku->tahun_terbit }}</td></tr>
                <tr><th>ISBN</th><td>{{ $buku->isbn ?? '-' }}</td></tr>
                <tr><th>Kategori</th><td><span class="pill pill-netral">{{ $buku->kategori->label }}</span></td></tr>
                <tr><th>Ketersediaan</th><td><span class="pill {{ $buku->jumlah_tersedia ? 'pill-success' : 'pill-danger' }}">{{ $buku->jumlah_tersedia }} tersedia dari {{ $buku->jumlah_total }} eksemplar</span></td></tr>
            </table>
            @if($buku->deskripsi)
                <div class="fw-bold mb-1">Sinopsis</div>
                <p class="text-muted mb-0">{{ $buku->deskripsi }}</p>
            @endif
        </div>
    </div>
</div>
<div class="kartu p-3">
    <h2 class="judul-kartu mb-3">Daftar Eksemplar</h2>
    <div class="tabel-wrap"><div class="table-responsive">
        <table class="table">
            <thead><tr><th>Kode Eksemplar</th><th>Lokasi Rak</th><th>Status</th><th>Perkiraan Kembali</th></tr></thead>
            <tbody>
            @forelse($buku->eksemplar as $e)
                <tr>
                    <td><code>{{ $e->kode_eksemplar }}</code></td>
                    <td>{{ $e->lokasi_rak ?? '-' }}</td>
                    <td>@include('partials.badge-eksemplar', ['e' => $e])</td>
                    <td class="text-nowrap">{{ $e->peminjamanAktif ? tgl($e->peminjamanAktif->tanggal_jatuh_tempo) : '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="kosong"><i class="bi bi-inbox"></i>Belum ada eksemplar.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div></div>
</div>
@endsection
