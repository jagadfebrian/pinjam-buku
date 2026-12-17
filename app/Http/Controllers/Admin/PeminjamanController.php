<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Eksemplar;
use App\Models\Peminjaman;
use App\Models\User;
use App\Services\AturanPeminjaman;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function __construct(private AturanPeminjaman $aturan) {}

    /** Daftar pinjaman aktif (tombol Kembalikan) dan denda belum lunas (tombol Tandai Lunas). */
    public function index(Request $request)
    {
        $tab = $request->tab === 'denda' ? 'denda' : 'aktif';

        $query = Peminjaman::with(['anggota', 'eksemplar.buku'])
            ->when($tab === 'aktif', fn ($q) => $q->aktif()->orderBy('tanggal_jatuh_tempo'))
            ->when($tab === 'denda', fn ($q) => $q->dendaBelumLunas()->orderBy('tanggal_kembali'))
            ->when($request->q, function ($q, $cari) {
                $q->where(fn ($w) => $w
                    ->whereHas('anggota', fn ($a) => $a->where('name', 'like', "%{$cari}%"))
                    ->orWhereHas('eksemplar', fn ($e) => $e->where('kode_eksemplar', 'like', "%{$cari}%"))
                    ->orWhereHas('eksemplar.buku', fn ($b) => $b->where('judul', 'like', "%{$cari}%")));
            })
            ->when($request->filter === 'pengingat', fn ($q) => $q->perluDiingatkan());

        $peminjaman = $query->paginate(15)->withQueryString();
        $jumlahAktif = Peminjaman::aktif()->count();
        $jumlahDenda = Peminjaman::dendaBelumLunas()->count();

        return view('admin.peminjaman.index', compact('peminjaman', 'tab', 'jumlahAktif', 'jumlahDenda'));
    }

    public function create()
    {
        return view('admin.peminjaman.create', [
            'anggota' => User::anggota()->orderBy('name')->get(),
            'lamaPinjam' => (int) config('perpustakaan.lama_pinjam_hari'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_user' => ['required', 'exists:users,id'],
            'kode_eksemplar' => ['required', 'string', 'max:30'],
            'tanggal_pinjam' => ['required', 'date', 'before_or_equal:today'],
        ]);

        $anggota = User::findOrFail($data['id_user']);
        $peminjaman = $this->aturan->pinjam($anggota, $data['kode_eksemplar'], $data['tanggal_pinjam'], $request->user());
        $peminjaman->load('eksemplar.buku');

        return redirect()->route('admin.peminjaman.create')
            ->with('sukses', "Peminjaman \"{$peminjaman->eksemplar->buku->judul}\" ({$peminjaman->eksemplar->kode_eksemplar}) oleh {$anggota->name} berhasil disimpan. Jatuh tempo: ".tgl($peminjaman->tanggal_jatuh_tempo).'.')
            ->with('anggota_terakhir', $anggota->id);
    }

    public function kembalikan(Peminjaman $peminjaman)
    {
        $peminjaman = $this->aturan->kembalikan($peminjaman);
        $peminjaman->load('eksemplar.buku', 'anggota');

        $pesan = "Buku \"{$peminjaman->eksemplar->buku->judul}\" dari {$peminjaman->anggota->name} sudah dikembalikan.";
        if ($peminjaman->denda > 0) {
            $pesan .= ' Terlambat '.$peminjaman->hari_terlambat.' hari, denda '.rupiah($peminjaman->denda).' (belum lunas).';
        }

        return back()->with('sukses', $pesan);
    }

    public function lunas(Peminjaman $peminjaman)
    {
        $this->aturan->tandaiLunas($peminjaman);

        return back()->with('sukses', 'Denda '.rupiah($peminjaman->denda).' sudah ditandai lunas.');
    }

    /** Perpanjangan oleh admin atas permintaan anggota di meja layanan. */
    public function perpanjang(Peminjaman $peminjaman)
    {
        $peminjaman = $this->aturan->perpanjang($peminjaman);

        return back()->with('sukses', 'Pinjaman diperpanjang. Jatuh tempo baru: '.tgl($peminjaman->tanggal_jatuh_tempo).'.');
    }

    /** JSON untuk panel "Info anggota" di form Tambah Peminjaman. */
    public function infoAnggota(User $user)
    {
        return response()->json($this->aturan->infoAnggota($user));
    }

    /** JSON untuk tombol "Cek" kode eksemplar. */
    public function cekEksemplar(Request $request)
    {
        $eksemplar = Eksemplar::with('buku')->where('kode_eksemplar', trim((string) $request->kode))->first();
        $alasan = $this->aturan->alasanEksemplarTidakBisa($eksemplar);

        return response()->json([
            'ditemukan' => (bool) $eksemplar,
            'bisa_dipinjam' => $alasan === null,
            'pesan' => $alasan,
            'kode' => $eksemplar?->kode_eksemplar,
            'judul' => $eksemplar?->buku->judul,
            'penulis' => $eksemplar?->buku->penulis,
            'lokasi_rak' => $eksemplar?->lokasi_rak,
            'kondisi' => $eksemplar?->kondisi,
            'status' => $eksemplar?->status,
        ]);
    }
}
