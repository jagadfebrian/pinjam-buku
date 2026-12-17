@extends('layouts.app')
@section('judul', 'Dashboard')
@section('konten')
<x-page-header eyebrow="Ringkasan Sirkulasi" judul="Dashboard" :sub="'Selamat datang, '.auth()->user()->name.' · '.now()->translatedFormat('l, d F Y')">
    <a href="{{ route('admin.peminjaman.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Tambah Peminjaman</a>
</x-page-header>

@php($kotak = [
    ['Total Buku', $widget['total_buku'], 'book', 'judul buku', false],
    ['Stok Buku', $widget['stok_buku'], 'box-seam', 'eksemplar tersedia', false],
    ['Sedang Dipinjam', $widget['sedang_dipinjam'], 'arrow-up-right-square', 'eksemplar', false],
    ['Terlambat', $widget['terlambat'], 'exclamation-triangle', 'pinjaman lewat jatuh tempo', $widget['terlambat'] > 0],
    ['Total Anggota', $widget['total_anggota'], 'people', 'anggota terdaftar', false],
    ['Peminjam Aktif', $widget['peminjam_aktif'], 'person-check', 'anggota sedang meminjam', false],
    ['Total Peminjaman', $widget['total_peminjaman'], 'journal-text', 'seluruh transaksi', false],
    ['Total Denda', rupiah($widget['total_denda']), 'cash-coin', 'belum lunas: '.rupiah($widget['denda_belum_lunas']), $widget['denda_belum_lunas'] > 0],
])
<div class="row g-3 mb-4">
    @foreach($kotak as [$label, $nilai, $ikon, $ket, $bahaya])
        <div class="col-6 col-xl-3">
            <div class="widget {{ $bahaya ? 'bahaya' : '' }}">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="label">{{ $label }}</div>
                    <span class="ikon"><i class="bi bi-{{ $ikon }}"></i></span>
                </div>
                <div class="nilai">{{ $nilai }}</div>
                <div class="ket">{{ $ket }}</div>
            </div>
        </div>
    @endforeach
</div>

<div class="kartu p-3 p-md-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div>
            <h2 class="judul-kartu"><i class="bi bi-bell me-1 text-tema"></i> Pengingat Jatuh Tempo (H-{{ config('perpustakaan.pengingat_hari') }} s.d. terlambat)</h2>
            <div class="small text-muted">Diurutkan dari yang paling lama terlambat.</div>
        </div>
        <a href="{{ route('admin.peminjaman.index', ['filter' => 'pengingat']) }}" class="btn btn-sm btn-outline-primary">Lihat semua ({{ $jumlahPengingat }}) <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="tabel-wrap"><div class="table-responsive">
        <table class="table table-hover">
            <thead><tr><th>Anggota</th><th>Judul Buku / Kode Eksemplar</th><th>Jatuh Tempo</th><th>Status</th></tr></thead>
            <tbody>
            @forelse($pengingat as $p)
                <tr>
                    <td class="fw-semibold">{{ $p->anggota->name }}</td>
                    <td>{{ $p->eksemplar->buku->judul }} <span class="text-muted">/</span> <code>{{ $p->eksemplar->kode_eksemplar }}</code></td>
                    <td class="text-nowrap">{{ tgl($p->tanggal_jatuh_tempo) }}</td>
                    <td><span class="pill pill-{{ $p->status_warna }}">{{ $p->status_teks }}</span></td>
                </tr>
            @empty
                <tr><td colspan="4" class="kosong"><i class="bi bi-emoji-smile"></i>Tidak ada pinjaman yang mendekati atau melewati jatuh tempo.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div></div>
</div>
@endsection
