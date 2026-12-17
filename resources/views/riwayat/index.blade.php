@extends('layouts.app')
@section('judul', 'Riwayat Peminjaman')
@section('konten')
@php($admin = auth()->user()->isAdmin())
<x-page-header eyebrow="Riwayat" judul="Riwayat Peminjaman" :sub="$admin ? 'Rekam jejak seluruh transaksi peminjaman.' : 'Semua buku yang pernah Anda pinjam.'" />

<x-filter :kunci="$admin ? ['nama', 'dari', 'sampai', 'status'] : ['dari', 'sampai', 'status']">
    @if($admin)
        <div class="col-md-6 col-lg-3">
            <label class="form-label">Nama anggota</label>
            <div class="input-ikon"><i class="bi bi-search"></i><input type="search" name="nama" value="{{ request('nama') }}" class="form-control" placeholder="Ketik nama anggota"></div>
        </div>
    @endif
    <div class="col-md-6 col-lg-3">
        <label class="form-label">Tanggal pinjam dari</label>
        <input type="date" name="dari" value="{{ request('dari') }}" class="form-control @error('dari') is-invalid @enderror" onchange="this.form.requestSubmit()">
    </div>
    <div class="col-md-6 col-lg-3">
        <label class="form-label">Sampai</label>
        <input type="date" name="sampai" value="{{ request('sampai') }}" class="form-control @error('sampai') is-invalid @enderror" onchange="this.form.requestSubmit()">
    </div>
    <div class="col-md-6 col-lg-3">
        <label class="form-label">Status</label>
        <select name="status" data-ts data-placeholder="Semua">
            <option value="">Semua</option>
            <option value="aktif" @selected(request('status') === 'aktif')>Masih dipinjam</option>
            <option value="kembali" @selected(request('status') === 'kembali')>Sudah kembali</option>
        </select>
    </div>
    @error('sampai')<div class="col-12 text-danger small">{{ $message }}</div>@enderror
</x-filter>

<div class="kartu p-3">
    <div class="tabel-wrap"><div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    @if($admin)<th>Anggota</th>@endif
                    <th>Judul Buku</th><th>Kode</th><th>Tgl Pinjam</th><th>Jatuh Tempo</th><th>Tgl Kembali</th><th>Perpanjangan</th><th>Denda</th><th>Status</th>
                    @if($admin)<th>Petugas</th>@endif
                </tr>
            </thead>
            <tbody>
            @forelse($riwayat as $p)
                <tr>
                    @if($admin)<td class="fw-semibold">{{ $p->anggota->name }}</td>@endif
                    <td>{{ $p->eksemplar->buku->judul }}</td>
                    <td><code>{{ $p->eksemplar->kode_eksemplar }}</code></td>
                    <td class="text-nowrap">{{ tgl($p->tanggal_pinjam) }}</td>
                    <td class="text-nowrap">{{ tgl($p->tanggal_jatuh_tempo) }}</td>
                    <td class="text-nowrap">{{ tgl($p->tanggal_kembali) }}</td>
                    <td>{{ $p->jumlah_perpanjangan }}x</td>
                    <td class="text-nowrap">
                        @if($p->denda > 0)
                            {{ rupiah($p->denda) }}
                            <span class="pill {{ $p->status_denda === 'lunas' ? 'pill-success' : 'pill-danger' }} ms-1">{{ $p->status_denda === 'lunas' ? 'Lunas' : 'Belum lunas' }}</span>
                        @elseif($p->terlambat)
                            <span class="text-danger small">berjalan {{ rupiah($p->denda_berjalan) }}</span>
                        @else - @endif
                    </td>
                    <td><span class="pill pill-{{ $p->status_warna }}">{{ $p->status_teks }}</span></td>
                    @if($admin)<td class="small text-muted">{{ $p->admin->name }}</td>@endif
                </tr>
            @empty
                <tr><td colspan="10" class="kosong"><i class="bi bi-clock-history"></i>Belum ada riwayat peminjaman.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div></div>
    <div class="mt-3">{{ $riwayat->links() }}</div>
</div>
@endsection
