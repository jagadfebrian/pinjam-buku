@extends('layouts.app')
@section('judul', 'Peminjaman Buku')
@section('konten')
<x-page-header eyebrow="Transaksi" judul="Peminjaman Buku" sub="Catat pengembalian, perpanjangan, dan pembayaran denda.">
    <a href="{{ route('admin.peminjaman.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Tambah Peminjaman</a>
</x-page-header>

<div class="tab-segmen">
    <a class="{{ $tab === 'aktif' ? 'active' : '' }}" href="{{ route('admin.peminjaman.index') }}"><i class="bi bi-book me-1"></i> Pinjaman Aktif <span class="hitung">{{ $jumlahAktif }}</span></a>
    <a class="{{ $tab === 'denda' ? 'active' : '' }}" href="{{ route('admin.peminjaman.index', ['tab' => 'denda']) }}"><i class="bi bi-cash-coin me-1"></i> Denda Belum Lunas <span class="hitung">{{ $jumlahDenda }}</span></a>
</div>

<x-filter :kunci="['q', 'filter']" :reset="route('admin.peminjaman.index', ['tab' => $tab])">
    <input type="hidden" name="tab" value="{{ $tab }}">
    <div class="col-md-7 col-lg-5">
        <label class="form-label">Cari</label>
        <div class="input-ikon"><i class="bi bi-search"></i><input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Anggota, judul, atau kode eksemplar"></div>
    </div>
    @if($tab === 'aktif')
        <div class="col-md-5 col-lg-4">
            <label class="form-label">Tampilkan</label>
            <select name="filter" data-ts data-placeholder="Semua pinjaman aktif">
                <option value="">Semua pinjaman aktif</option>
                <option value="pengingat" @selected(request('filter') === 'pengingat')>Jatuh tempo H-{{ config('perpustakaan.pengingat_hari') }} / terlambat</option>
            </select>
        </div>
    @endif
</x-filter>

<div class="kartu p-3">
    <div class="tabel-wrap"><div class="table-responsive">
        <table class="table table-hover">
            <thead>
            @if($tab === 'aktif')
                <tr><th>Anggota</th><th>Judul Buku</th><th>Kode</th><th>Tgl Pinjam</th><th>Jatuh Tempo</th><th>Perpanjangan</th><th>Status</th><th class="text-end">Aksi</th></tr>
            @else
                <tr><th>Anggota</th><th>Judul Buku</th><th>Kode</th><th>Jatuh Tempo</th><th>Tgl Kembali</th><th>Terlambat</th><th>Denda</th><th class="text-end">Aksi</th></tr>
            @endif
            </thead>
            <tbody>
            @forelse($peminjaman as $p)
                <tr>
                    <td class="fw-semibold">{{ $p->anggota->name }}</td>
                    <td>{{ $p->eksemplar->buku->judul }}</td>
                    <td><code>{{ $p->eksemplar->kode_eksemplar }}</code></td>
                    @if($tab === 'aktif')
                        <td class="text-nowrap">{{ tgl($p->tanggal_pinjam) }}</td>
                        <td class="text-nowrap">{{ tgl($p->tanggal_jatuh_tempo) }}</td>
                        <td>{{ $p->jumlah_perpanjangan }} / {{ config('perpustakaan.maks_perpanjangan') }}</td>
                        <td><span class="pill pill-{{ $p->status_warna }}">{{ $p->status_teks }}</span></td>
                        <td class="text-end text-nowrap">
                            <form method="POST" action="{{ route('admin.peminjaman.kembalikan', $p) }}" class="d-inline"
                                  data-konfirmasi="Catat pengembalian {{ $p->eksemplar->kode_eksemplar }} oleh {{ $p->anggota->name }}?{{ $p->terlambat ? ' Denda: '.rupiah($p->denda_berjalan) : '' }}">
                                @csrf
                                <button class="btn btn-sm btn-success"><i class="bi bi-box-arrow-in-left me-1"></i>Kembalikan</button>
                            </form>
                            <form method="POST" action="{{ route('admin.peminjaman.perpanjang', $p) }}" class="d-inline" data-konfirmasi="Perpanjang pinjaman ini {{ config('perpustakaan.lama_perpanjangan_hari') }} hari?">
                                @csrf
                                <button class="btn btn-sm btn-outline-primary"><i class="bi bi-calendar-plus me-1"></i>Perpanjang</button>
                            </form>
                        </td>
                    @else
                        <td class="text-nowrap">{{ tgl($p->tanggal_jatuh_tempo) }}</td>
                        <td class="text-nowrap">{{ tgl($p->tanggal_kembali) }}</td>
                        <td>{{ $p->hari_terlambat }} hari</td>
                        <td><span class="pill pill-danger">{{ rupiah($p->denda) }}</span></td>
                        <td class="text-end">
                            <form method="POST" action="{{ route('admin.peminjaman.lunas', $p) }}" data-konfirmasi="Tandai denda {{ rupiah($p->denda) }} dari {{ $p->anggota->name }} sudah dibayar?">
                                @csrf
                                <button class="btn btn-sm btn-warning"><i class="bi bi-cash me-1"></i>Tandai Lunas</button>
                            </form>
                        </td>
                    @endif
                </tr>
            @empty
                <tr><td colspan="8" class="kosong"><i class="bi bi-inbox"></i>{{ $tab === 'aktif' ? 'Tidak ada pinjaman aktif.' : 'Tidak ada denda yang belum lunas.' }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div></div>
    <div class="mt-3">{{ $peminjaman->links() }}</div>
</div>
@endsection
