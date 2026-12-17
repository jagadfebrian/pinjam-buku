<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Peminjaman extends Model
{
    protected $table = 'peminjaman';

    protected $fillable = [
        'id_user', 'id_admin', 'id_eksemplar', 'tanggal_pinjam', 'tanggal_jatuh_tempo',
        'tanggal_kembali', 'jumlah_perpanjangan', 'denda', 'status_denda',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pinjam' => 'date',
            'tanggal_jatuh_tempo' => 'date',
            'tanggal_kembali' => 'date',
            'jumlah_perpanjangan' => 'integer',
            'denda' => 'decimal:2',
        ];
    }

    public function anggota(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_admin');
    }

    public function eksemplar(): BelongsTo
    {
        return $this->belongsTo(Eksemplar::class, 'id_eksemplar');
    }

    /* ---------- Scope ---------- */

    /** Pinjaman aktif: belum dikembalikan. */
    public function scopeAktif($query)
    {
        return $query->whereNull('tanggal_kembali');
    }

    /** Terlambat: belum dikembalikan dan jatuh tempo < hari ini (tidak disimpan sebagai kolom). */
    public function scopeTerlambat($query)
    {
        return $query->whereNull('tanggal_kembali')
            ->whereDate('tanggal_jatuh_tempo', '<', Carbon::today());
    }

    /** Pinjaman aktif yang jatuh tempo dalam H-2 atau sudah terlambat. */
    public function scopePerluDiingatkan($query)
    {
        return $query->whereNull('tanggal_kembali')
            ->whereDate('tanggal_jatuh_tempo', '<=', Carbon::today()->addDays(config('perpustakaan.pengingat_hari')));
    }

    public function scopeDendaBelumLunas($query)
    {
        return $query->where('status_denda', 'belum_lunas');
    }

    /* ---------- Atribut bantu ---------- */

    public function getSudahKembaliAttribute(): bool
    {
        return $this->tanggal_kembali !== null;
    }

    public function getTerlambatAttribute(): bool
    {
        return ! $this->sudah_kembali && $this->tanggal_jatuh_tempo->lt(Carbon::today());
    }

    /** Selisih hari ke jatuh tempo (negatif = sudah lewat). */
    public function getSisaHariAttribute(): int
    {
        return (int) Carbon::today()->diffInDays($this->tanggal_jatuh_tempo, false);
    }

    public function getHariTerlambatAttribute(): int
    {
        $acuan = $this->tanggal_kembali ?? Carbon::today();
        $selisih = (int) $this->tanggal_jatuh_tempo->diffInDays($acuan, false);

        return max(0, $selisih);
    }

    /** Denda berjalan untuk pinjaman aktif yang terlambat (belum disimpan). */
    public function getDendaBerjalanAttribute(): int
    {
        return $this->hari_terlambat * (int) config('perpustakaan.denda_per_hari');
    }

    /** Teks status untuk tabel (mis. "Terlambat 2 hari (Rp2.000)"). */
    public function getStatusTeksAttribute(): string
    {
        if ($this->sudah_kembali) {
            return 'Dikembalikan';
        }
        $sisa = $this->sisa_hari;
        if ($sisa < 0) {
            return 'Terlambat '.abs($sisa).' hari ('.rupiah($this->denda_berjalan).')';
        }
        if ($sisa === 0) {
            return 'Jatuh tempo hari ini';
        }
        if ($sisa === 1) {
            return 'Jatuh tempo besok';
        }
        if ($sisa <= config('perpustakaan.pengingat_hari')) {
            return "Jatuh tempo {$sisa} hari lagi";
        }

        return 'Dipinjam';
    }

    /** Kelas warna Bootstrap untuk badge status. */
    public function getStatusWarnaAttribute(): string
    {
        if ($this->sudah_kembali) {
            return 'secondary';
        }
        $sisa = $this->sisa_hari;
        if ($sisa < 0) {
            return 'danger';
        }
        if ($sisa <= config('perpustakaan.pengingat_hari')) {
            return 'warning';
        }

        return 'primary';
    }
}
