<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Services\AturanPeminjaman;
use Illuminate\Http\Request;

/** Halaman Pinjaman Saya: dashboard anggota beserta pengingat jatuh tempo. */
class PinjamanSayaController extends Controller
{
    public function __construct(private AturanPeminjaman $aturan) {}

    public function index(Request $request)
    {
        $user = $request->user();

        $aktif = $user->peminjaman()->aktif()
            ->with('eksemplar.buku')
            ->orderBy('tanggal_jatuh_tempo')
            ->get()
            ->each(fn ($p) => $p->alasan_tidak_bisa_perpanjang = $this->aturan->alasanTidakBisaPerpanjang($p));

        $batasPengingat = (int) config('perpustakaan.pengingat_hari');
        $pengingat = $aktif->filter(fn ($p) => $p->sisa_hari <= $batasPengingat);

        $ringkasan = [
            'aktif' => $aktif->count(),
            'maks' => (int) config('perpustakaan.maks_pinjaman_aktif'),
            'jatuh_tempo_terdekat' => $aktif->first()?->tanggal_jatuh_tempo,
            'denda_belum_lunas' => (float) $user->peminjaman()->dendaBelumLunas()->sum('denda'),
        ];

        return view('anggota.pinjaman-saya', compact('aktif', 'pengingat', 'ringkasan'));
    }

    public function perpanjang(Request $request, Peminjaman $peminjaman)
    {
        // Anggota hanya boleh memperpanjang pinjamannya sendiri
        abort_unless($peminjaman->id_user === $request->user()->id, 403);

        $peminjaman = $this->aturan->perpanjang($peminjaman);
        $peminjaman->load('eksemplar.buku');

        return back()->with('sukses', "Pinjaman \"{$peminjaman->eksemplar->buku->judul}\" berhasil diperpanjang. Jatuh tempo baru: ".tgl($peminjaman->tanggal_jatuh_tempo).'.');
    }
}
