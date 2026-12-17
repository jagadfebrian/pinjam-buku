<?php

namespace App\Services;

use App\Models\Eksemplar;
use App\Models\Peminjaman;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Aturan bisnis Modul Transaksi dan Perpanjangan (Tabel 5 dokumen desain).
 * Semua nilai diambil dari config/perpustakaan.php.
 */
class AturanPeminjaman
{
    /** Ringkasan kondisi anggota untuk panel "Info anggota". */
    public function infoAnggota(User $anggota): array
    {
        $aktif = $anggota->peminjaman()->aktif()->count();
        $terlambat = $anggota->peminjaman()->terlambat()->count();
        $denda = (float) $anggota->peminjaman()->dendaBelumLunas()->sum('denda');
        $alasan = $this->alasanTidakBolehMeminjam($anggota);

        return [
            'id' => $anggota->id,
            'nama' => $anggota->name,
            'pinjaman_aktif' => $aktif,
            'maks_pinjaman' => (int) config('perpustakaan.maks_pinjaman_aktif'),
            'pinjaman_terlambat' => $terlambat,
            'denda_belum_lunas' => $denda,
            'denda_belum_lunas_teks' => rupiah($denda),
            'boleh_meminjam' => empty($alasan),
            'alasan' => $alasan,
        ];
    }

    /** Daftar alasan penolakan peminjaman baru. Kosong = boleh meminjam. */
    public function alasanTidakBolehMeminjam(User $anggota): array
    {
        $alasan = [];
        $maks = (int) config('perpustakaan.maks_pinjaman_aktif');

        if ($anggota->role !== 'user') {
            $alasan[] = 'Pengguna yang dipilih bukan anggota.';
        }
        if ($anggota->peminjaman()->aktif()->count() >= $maks) {
            $alasan[] = "Anggota sudah meminjam {$maks} eksemplar (batas maksimal).";
        }
        if ($anggota->peminjaman()->terlambat()->exists()) {
            $alasan[] = 'Anggota masih punya pinjaman yang terlambat dikembalikan.';
        }
        if ($anggota->peminjaman()->dendaBelumLunas()->exists()) {
            $alasan[] = 'Anggota masih punya denda yang belum lunas.';
        }

        return $alasan;
    }

    /** Alasan eksemplar tidak bisa dipinjam. Null = bisa. */
    public function alasanEksemplarTidakBisa(?Eksemplar $eksemplar): ?string
    {
        if (! $eksemplar) {
            return 'Kode eksemplar tidak ditemukan.';
        }
        if ($eksemplar->status === 'dipinjam') {
            return "Eksemplar {$eksemplar->kode_eksemplar} sedang dipinjam.";
        }
        if ($eksemplar->status !== 'tersedia') {
            return "Eksemplar {$eksemplar->kode_eksemplar} tidak tersedia (kondisi: {$eksemplar->kondisi}).";
        }

        return null;
    }

    public function hitungJatuhTempo($tanggalPinjam): Carbon
    {
        return Carbon::parse($tanggalPinjam)->startOfDay()->addDays((int) config('perpustakaan.lama_pinjam_hari'));
    }

    /**
     * Catat peminjaman baru. Status eksemplar dan transaksi disimpan
     * dalam satu database transaction.
     *
     * @throws ValidationException
     */
    public function pinjam(User $anggota, string $kodeEksemplar, $tanggalPinjam, User $admin): Peminjaman
    {
        return DB::transaction(function () use ($anggota, $kodeEksemplar, $tanggalPinjam, $admin) {
            // Kunci baris agar dua petugas tidak meminjamkan eksemplar yang sama bersamaan
            $anggota = User::whereKey($anggota->id)->lockForUpdate()->first();
            $eksemplar = Eksemplar::where('kode_eksemplar', trim($kodeEksemplar))->lockForUpdate()->first();

            $alasan = $this->alasanTidakBolehMeminjam($anggota);
            if ($pesan = $this->alasanEksemplarTidakBisa($eksemplar)) {
                $alasan[] = $pesan;
            }
            if ($alasan) {
                throw ValidationException::withMessages(['peminjaman' => $alasan]);
            }

            $peminjaman = Peminjaman::create([
                'id_user' => $anggota->id,
                'id_admin' => $admin->id,
                'id_eksemplar' => $eksemplar->id,
                'tanggal_pinjam' => Carbon::parse($tanggalPinjam)->toDateString(),
                'tanggal_jatuh_tempo' => $this->hitungJatuhTempo($tanggalPinjam)->toDateString(),
                'jumlah_perpanjangan' => 0,
                'denda' => 0,
                'status_denda' => 'tidak_ada',
            ]);

            $eksemplar->update(['status' => 'dipinjam']);

            return $peminjaman;
        });
    }

    /**
     * Catat pengembalian dan hitung denda:
     * (tanggal kembali − tanggal jatuh tempo) × tarif.
     */
    public function kembalikan(Peminjaman $peminjaman, $tanggalKembali = null): Peminjaman
    {
        return DB::transaction(function () use ($peminjaman, $tanggalKembali) {
            $peminjaman = Peminjaman::whereKey($peminjaman->id)->lockForUpdate()->first();

            if ($peminjaman->tanggal_kembali) {
                throw ValidationException::withMessages(['peminjaman' => 'Pinjaman ini sudah dikembalikan.']);
            }

            $tanggal = Carbon::parse($tanggalKembali ?? Carbon::today())->startOfDay();
            $hariTerlambat = max(0, (int) $peminjaman->tanggal_jatuh_tempo->diffInDays($tanggal, false));
            $denda = $hariTerlambat * (int) config('perpustakaan.denda_per_hari');

            $peminjaman->update([
                'tanggal_kembali' => $tanggal->toDateString(),
                'denda' => $denda,
                'status_denda' => $denda > 0 ? 'belum_lunas' : 'tidak_ada',
            ]);

            $eksemplar = $peminjaman->eksemplar;
            $eksemplar->update(['status' => Eksemplar::statusDariKondisi($eksemplar->kondisi)]);

            return $peminjaman;
        });
    }

    public function tandaiLunas(Peminjaman $peminjaman): void
    {
        if ($peminjaman->status_denda !== 'belum_lunas') {
            throw ValidationException::withMessages(['peminjaman' => 'Pinjaman ini tidak punya denda yang belum lunas.']);
        }
        $peminjaman->update(['status_denda' => 'lunas']);
    }

    /** Alasan pinjaman tidak bisa diperpanjang. Null = bisa. */
    public function alasanTidakBisaPerpanjang(Peminjaman $peminjaman): ?string
    {
        $maks = (int) config('perpustakaan.maks_perpanjangan');

        if ($peminjaman->tanggal_kembali) {
            return 'Buku sudah dikembalikan.';
        }
        if ($peminjaman->tanggal_jatuh_tempo->lt(Carbon::today())) {
            return 'Sudah lewat jatuh tempo, kembalikan buku dan bayar denda.';
        }
        if ($peminjaman->jumlah_perpanjangan >= $maks) {
            return "Sudah diperpanjang {$maks} kali (batas maksimal).";
        }

        $lain = Peminjaman::where('id_user', $peminjaman->id_user);
        if ((clone $lain)->dendaBelumLunas()->exists()) {
            return 'Masih ada denda yang belum lunas.';
        }
        if ((clone $lain)->terlambat()->exists()) {
            return 'Masih ada pinjaman lain yang terlambat.';
        }

        return null;
    }

    /** @throws ValidationException */
    public function perpanjang(Peminjaman $peminjaman): Peminjaman
    {
        return DB::transaction(function () use ($peminjaman) {
            $peminjaman = Peminjaman::whereKey($peminjaman->id)->lockForUpdate()->first();

            if ($alasan = $this->alasanTidakBisaPerpanjang($peminjaman)) {
                throw ValidationException::withMessages(['peminjaman' => $alasan]);
            }

            $peminjaman->update([
                'tanggal_jatuh_tempo' => $peminjaman->tanggal_jatuh_tempo
                    ->copy()->addDays((int) config('perpustakaan.lama_perpanjangan_hari'))->toDateString(),
                'jumlah_perpanjangan' => $peminjaman->jumlah_perpanjangan + 1,
            ]);

            return $peminjaman;
        });
    }
}
