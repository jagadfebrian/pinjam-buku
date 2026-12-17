@extends('layouts.app')
@section('judul', 'Data Eksemplar')
@section('konten')
<x-page-header eyebrow="Data Buku" judul="Data Eksemplar" sub="Setiap buku fisik punya kode unik yang bisa dicetak sebagai barcode.">
    <button form="form-label" class="btn btn-outline-secondary"><i class="bi bi-printer me-1"></i> Cetak Label Terpilih</button>
    <a href="{{ route('admin.eksemplar.create') }}" data-modal-url="{{ route('admin.eksemplar.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Tambah Eksemplar</a>
</x-page-header>

<x-filter :kunci="['q', 'status', 'kondisi']">
    <div class="col-md-12 col-lg-4">
        <label class="form-label">Cari</label>
        <div class="input-ikon"><i class="bi bi-search"></i><input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Kode, judul, atau rak"></div>
    </div>
    <div class="col-md-6 col-lg-4">
        <label class="form-label">Status</label>
        <select name="status[]" multiple data-ts data-placeholder="Semua status" data-cari="Cari status...">
            @foreach(\App\Models\Eksemplar::STATUS as $s)
                <option value="{{ $s }}" @selected(in_array($s, (array) request('status'), true))>{{ ucfirst(str_replace('_', ' ', $s)) }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6 col-lg-4">
        <label class="form-label">Kondisi</label>
        <select name="kondisi[]" multiple data-ts data-placeholder="Semua kondisi" data-cari="Cari kondisi...">
            @foreach(\App\Models\Eksemplar::KONDISI as $k)
                <option value="{{ $k }}" @selected(in_array($k, (array) request('kondisi'), true))>{{ ucfirst($k) }}</option>
            @endforeach
        </select>
    </div>
</x-filter>

<form id="form-label" method="GET" action="{{ route('admin.eksemplar.label') }}" target="_blank"></form>
<div class="kartu p-3">
    <div class="tabel-wrap"><div class="table-responsive">
        <table class="table table-hover">
            <thead><tr>
                <th style="width:44px"><input type="checkbox" class="form-check-input" data-pilih-semua=".pilih-label" title="Pilih semua"></th>
                <th>Kode Eksemplar</th><th>Judul Buku</th><th>Lokasi Rak</th><th>Kondisi</th><th>Status</th><th>Peminjam</th><th class="text-end">Aksi</th>
            </tr></thead>
            <tbody>
            @forelse($eksemplar as $e)
                <tr>
                    <td><input type="checkbox" class="form-check-input pilih-label" name="ids[]" value="{{ $e->id }}" form="form-label"></td>
                    <td><code>{{ $e->kode_eksemplar }}</code></td>
                    <td><a href="{{ route('admin.buku.show', $e->id_buku) }}" class="text-decoration-none fw-semibold">{{ $e->buku->judul }}</a></td>
                    <td>{{ $e->lokasi_rak ?? '-' }}</td>
                    <td>@include('partials.badge-eksemplar', ['e' => $e, 'tampil' => 'kondisi'])</td>
                    <td>@include('partials.badge-eksemplar', ['e' => $e])</td>
                    <td>{{ $e->peminjamanAktif?->anggota->name ?? '-' }}</td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('admin.eksemplar.label', ['ids' => [$e->id]]) }}" target="_blank" class="btn btn-sm btn-outline-secondary btn-ikon" title="Cetak label"><i class="bi bi-upc"></i></a>
                        <a href="{{ route('admin.eksemplar.edit', $e) }}" data-modal-url="{{ route('admin.eksemplar.edit', $e) }}" class="btn btn-sm btn-outline-primary btn-ikon" title="Ubah"><i class="bi bi-pencil"></i></a>
                        @include('partials.hapus', ['url' => route('admin.eksemplar.destroy', $e), 'pesan' => "Hapus eksemplar {$e->kode_eksemplar}?"])
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="kosong"><i class="bi bi-search"></i>Data eksemplar tidak ditemukan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div></div>
    <div class="mt-3">{{ $eksemplar->links() }}</div>
</div>
@endsection
@push('scripts')
<script>
    document.getElementById('form-label').addEventListener('submit', e => {
        if (!document.querySelector('.pilih-label:checked')) {
            e.preventDefault();
            const m = document.getElementById('modal-konfirmasi');
            m.querySelector('.pesan').textContent = 'Centang minimal satu eksemplar yang labelnya ingin dicetak.';
            m.querySelector('.ya').classList.add('d-none');
            m.addEventListener('hidden.bs.modal', () => m.querySelector('.ya').classList.remove('d-none'), { once: true });
            bootstrap.Modal.getOrCreateInstance(m).show();
        }
    });
</script>
@endpush
