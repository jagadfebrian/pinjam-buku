@extends('layouts.app')
@section('judul', 'Tambah Peminjaman')
@section('konten')
<x-page-header eyebrow="Transaksi" judul="Tambah Peminjaman" :kembali="route('admin.peminjaman.index')" />

<form method="POST" action="{{ route('admin.peminjaman.store') }}" id="form-pinjam" data-kunci-simpan>
@csrf
<div class="row g-4">
    <div class="col-lg-7">
        <div class="kartu p-3 p-md-4">
            <div class="mb-3">
                <label class="form-label wajib" for="id_user">Anggota</label>
                <select name="id_user" id="id_user" class="@error('id_user') is-invalid @enderror" data-ts data-placeholder="Pilih / ketik nama anggota" data-cari="Cari nama atau email anggota..." required>
                    <option value="">Pilih / ketik nama anggota</option>
                    @foreach($anggota as $a)
                        <option value="{{ $a->id }}" @selected(old('id_user', session('anggota_terakhir')) == $a->id)>{{ $a->name }} ({{ $a->email }})</option>
                    @endforeach
                </select>
                @error('id_user')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>

            <label class="form-label wajib" for="kode_eksemplar">Kode Eksemplar</label>
            <div class="d-flex gap-2 mb-2">
                <div class="input-ikon flex-grow-1">
                    <i class="bi bi-upc-scan"></i>
                    <input type="text" name="kode_eksemplar" id="kode_eksemplar" value="{{ old('kode_eksemplar') }}" class="form-control @error('kode_eksemplar') is-invalid @enderror" placeholder="Scan barcode atau ketik, mis. EKS-0031" autocomplete="off" required>
                </div>
                <button type="button" class="btn btn-outline-primary px-4" id="btn-cek">Cek</button>
            </div>
            @error('kode_eksemplar')<div class="text-danger small mb-2">{{ $message }}</div>@enderror
            <div id="info-eksemplar" class="info-box mb-3 d-none"></div>

            <div class="row g-3 mb-2">
                <div class="col-md-6">
                    <label class="form-label wajib" for="tanggal_pinjam">Tanggal Pinjam</label>
                    <input type="date" name="tanggal_pinjam" id="tanggal_pinjam" value="{{ old('tanggal_pinjam', now()->toDateString()) }}" max="{{ now()->toDateString() }}" class="form-control @error('tanggal_pinjam') is-invalid @enderror" required>
                    @error('tanggal_pinjam')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="jatuh_tempo">Jatuh Tempo (otomatis +{{ $lamaPinjam }} hari)</label>
                    <input type="text" id="jatuh_tempo" class="form-control bg-light" readonly tabindex="-1">
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('admin.peminjaman.index') }}" class="btn btn-light">Batal</a>
                <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check2-circle me-1"></i> Simpan Peminjaman</button>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="info-box" id="info-anggota">
            <div class="fw-bold mb-1"><i class="bi bi-person-vcard me-1 text-tema"></i> Info anggota</div>
            <div class="text-muted small">Pilih anggota untuk melihat pinjaman aktif, keterlambatan, dan denda.</div>
        </div>
        <div class="kartu p-3 mt-3 small">
            <div class="fw-bold mb-2"><i class="bi bi-shield-check me-1 text-tema"></i> Aturan peminjaman</div>
            <ul class="mb-0 ps-3 text-muted">
                <li>Maksimal {{ config('perpustakaan.maks_pinjaman_aktif') }} eksemplar aktif per anggota.</li>
                <li>Lama pinjam {{ $lamaPinjam }} hari, bisa diperpanjang {{ config('perpustakaan.maks_perpanjangan') }}x.</li>
                <li>Anggota dengan pinjaman terlambat atau denda belum lunas tidak bisa meminjam.</li>
                <li>Denda {{ rupiah(config('perpustakaan.denda_per_hari')) }} per hari per eksemplar.</li>
            </ul>
        </div>
    </div>
</div>
</form>
@endsection

@push('scripts')
<script>
(() => {
    const lamaPinjam = {{ $lamaPinjam }};
    const urlInfo = @json(url('admin/peminjaman/info-anggota')) + '/';
    const urlCek = @json(route('admin.peminjaman.cek-eksemplar'));
    const $ = id => document.getElementById(id);
    const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

    // Tombol Simpan memakai sistem yang sama dengan form lain (app.js: data-kunci-simpan).
    // Di sini hanya ditambah syarat khusus: anggota boleh meminjam & eksemplar bisa dipinjam.
    const form = $('form-pinjam');
    const perbaruiTombol = () => PB.cekKunciSimpan(form);

    // Jatuh tempo otomatis = tanggal pinjam + lama pinjam
    function hitungJatuhTempo() {
        const v = $('tanggal_pinjam').value;
        if (!v) { $('jatuh_tempo').value = ''; return; }
        const d = new Date(v + 'T00:00:00');
        d.setDate(d.getDate() + lamaPinjam);
        $('jatuh_tempo').value = String(d.getDate()).padStart(2, '0') + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + d.getFullYear();
    }
    $('tanggal_pinjam').addEventListener('change', hitungJatuhTempo);
    hitungJatuhTempo();

    // Info anggota
    async function muatAnggota() {
        const pilih = $('id_user');
        const id = pilih.value;
        const box = $('info-anggota');
        pilih.setCustomValidity(id ? 'Info anggota sedang dimuat' : '');
        perbaruiTombol();
        if (!id) { box.classList.remove('ok', 'gagal'); box.innerHTML = '<div class="fw-bold mb-1">Info anggota</div><div class="text-muted small">Pilih anggota terlebih dahulu.</div>'; return; }
        try {
            const r = await fetch(urlInfo + id, { headers: { 'Accept': 'application/json' } });
            const d = await r.json();
            box.innerHTML = `
                <div class="fw-bold mb-2"><i class="bi bi-person-vcard me-1"></i> Info anggota: ${esc(d.nama)}</div>
                <div>Pinjaman aktif: <strong>${d.pinjaman_aktif} dari ${d.maks_pinjaman}</strong></div>
                <div>Pinjaman terlambat: <strong>${d.pinjaman_terlambat}</strong></div>
                <div>Denda belum lunas: <strong>${esc(d.denda_belum_lunas_teks)}</strong></div>
                <div class="mt-2"><span class="pill ${d.boleh_meminjam ? 'pill-success' : 'pill-danger'}">Status: ${d.boleh_meminjam ? 'BOLEH MEMINJAM' : 'TIDAK BOLEH MEMINJAM'}</span></div>
                ${d.alasan.length ? '<ul class="small text-danger mb-0 mt-1 ps-3">' + d.alasan.map(a => '<li>' + esc(a) + '</li>').join('') + '</ul>' : ''}`;
            box.classList.toggle('gagal', !d.boleh_meminjam);
            box.classList.toggle('ok', d.boleh_meminjam);
            pilih.setCustomValidity(d.boleh_meminjam ? '' : 'Anggota ini tidak boleh meminjam');
        } catch (err) {
            pilih.setCustomValidity('Info anggota gagal dimuat, pilih ulang anggotanya');
        }
        perbaruiTombol();
    }
    $('id_user').addEventListener('change', muatAnggota);

    // Cek kode eksemplar (barcode scanner bekerja seperti keyboard + Enter)
    async function cekEksemplar() {
        const input = $('kode_eksemplar');
        const kode = input.value.trim();
        const box = $('info-eksemplar');
        if (!kode) { input.setCustomValidity(''); perbaruiTombol(); return; }
        input.setCustomValidity('Kode eksemplar sedang dicek');
        perbaruiTombol();
        try {
            const r = await fetch(urlCek + '?kode=' + encodeURIComponent(kode), { headers: { 'Accept': 'application/json' } });
            const d = await r.json();
            box.classList.remove('d-none', 'ok', 'gagal');
            if (!d.ditemukan) {
                box.classList.add('gagal');
                box.innerHTML = '<span class="text-danger"><i class="bi bi-x-circle"></i> ' + esc(d.pesan) + '</span>';
                input.setCustomValidity('Kode eksemplar tidak ditemukan');
            } else {
                box.classList.add(d.bisa_dipinjam ? 'ok' : 'gagal');
                box.innerHTML = `<div class="fw-bold">${esc(d.judul)} — ${esc(d.penulis)}</div>
                    <div>${esc(d.lokasi_rak || '-')} • Kondisi: ${esc(d.kondisi)} • Status: ${esc(d.status.replace('_', ' '))}</div>
                    ${d.pesan ? '<div class="text-danger small mt-1">' + esc(d.pesan) + '</div>' : ''}`;
                input.setCustomValidity(d.bisa_dipinjam ? '' : 'Eksemplar ini tidak bisa dipinjam');
            }
        } catch (err) {
            input.setCustomValidity('Kode eksemplar gagal dicek, coba tekan Cek lagi');
        }
        perbaruiTombol();
    }
    $('btn-cek').addEventListener('click', cekEksemplar);
    $('kode_eksemplar').addEventListener('keydown', e => {
        if (e.key === 'Enter') { e.preventDefault(); cekEksemplar(); }
    });
    // Kode diubah setelah dicek: wajib cek ulang
    $('kode_eksemplar').addEventListener('input', e => {
        $('info-eksemplar').classList.add('d-none');
        e.target.setCustomValidity(e.target.value.trim() ? 'Kode eksemplar belum dicek, tekan Cek atau Enter' : '');
    });

    if ($('id_user').value) muatAnggota();
    if ($('kode_eksemplar').value) cekEksemplar();
    perbaruiTombol();
})();
</script>
@endpush