@extends('layouts.app')
@section('judul', 'Katalog Buku')
@section('konten')
<x-page-header eyebrow="Koleksi Perpustakaan" judul="Katalog Buku" sub="Cek ketersediaan dan lokasi rak sebelum datang ke perpustakaan." />

<x-filter :kunci="['q', 'kategori']" judul="Cari Buku">
    <div class="col-md-6 col-lg-6">
        <label class="form-label">Kata kunci</label>
        <div class="input-ikon"><i class="bi bi-search"></i><input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari judul, penulis, atau ISBN…"></div>
    </div>
    <div class="col-md-4 col-lg-4">
        <label class="form-label">Kategori</label>
        @include('partials.pilih-kategori')
    </div>
    <div class="col-md-2 col-lg-2 d-grid">
        <button class="btn btn-primary"><i class="bi bi-search me-1"></i> Cari</button>
    </div>
</x-filter>

<div class="text-muted small mb-3">
    Menampilkan <strong>{{ $buku->count() }}</strong> dari <strong>{{ $buku->total() }}</strong> judul{{ request()->hasAny(['q', 'kategori']) ? ' yang cocok (total koleksi '.$totalJudul.' judul)' : '' }}
</div>

<div class="row g-3">
    @forelse($buku as $b)
        <div class="col-md-6 col-xxl-4">
            <div class="kartu kartu-buku p-3 h-100 d-flex flex-column">
                <div class="d-flex gap-3">
                    @if($b->sampul_url)
                        <img src="{{ $b->sampul_url }}" class="sampul" alt="Sampul {{ $b->judul }}">
                    @else
                        <div class="sampul"><i class="bi bi-book"></i></div>
                    @endif
                    <div class="min-w-0">
                        <div class="fw-bold fs-6 lh-sm mb-1">{{ $b->judul }}</div>
                        <div>{{ $b->penulis }}</div>
                        <div class="text-muted small">{{ $b->penerbit }}, {{ $b->tahun_terbit }}</div>
                        <span class="pill pill-netral mt-2 text-wrap text-start">{{ $b->kategori->label }}</span>
                    </div>
                </div>
                <div class="text-muted small mt-3">ISBN {{ $b->isbn ?? '-' }}</div>
                <div class="d-flex justify-content-between align-items-center mt-1">
                    @if($b->jumlah_total === 0)
                        <span class="pill pill-secondary">Belum ada eksemplar</span>
                    @elseif($b->jumlah_tersedia === 0)
                        <span class="pill pill-danger">Semua sedang dipinjam</span>
                    @else
                        <span class="pill pill-success">Tersedia {{ $b->jumlah_tersedia }} dari {{ $b->jumlah_total }}</span>
                    @endif
                    <span class="small text-muted"><i class="bi bi-geo-alt"></i> {{ $b->lokasi_rak }}</span>
                </div>
                <a href="{{ route('katalog.show', $b) }}" class="btn btn-outline-primary btn-sm w-100 mt-auto" style="margin-top: 1rem !important">Lihat Detail</a>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="kartu kosong"><i class="bi bi-search"></i>Buku tidak ditemukan. Coba kata kunci lain.</div></div>
    @endforelse
</div>
<div class="mt-3">{{ $buku->links() }}</div>
@endsection
