<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Eksemplar extends Model
{
    protected $table = 'eksemplar';

    protected $fillable = ['id_buku', 'kode_eksemplar', 'lokasi_rak', 'kondisi', 'status'];

    public const KONDISI = ['baik', 'rusak', 'hilang'];

    public const STATUS = ['tersedia', 'dipinjam', 'tidak_tersedia'];

    public function buku(): BelongsTo
    {
        return $this->belongsTo(Buku::class, 'id_buku');
    }

    public function peminjaman(): HasMany
    {
        return $this->hasMany(Peminjaman::class, 'id_eksemplar');
    }

    public function peminjamanAktif(): HasOne
    {
        return $this->hasOne(Peminjaman::class, 'id_eksemplar')->whereNull('tanggal_kembali');
    }

    /**
     * Status sirkulasi untuk eksemplar yang tidak sedang dipinjam,
     * berdasarkan kondisi fisiknya.
     */
    public static function statusDariKondisi(string $kondisi): string
    {
        return $kondisi === 'baik' ? 'tersedia' : 'tidak_tersedia';
    }

    /** Buat kode eksemplar berikutnya, misalnya EKS-0042. */
    public static function kodeBerikutnya(): string
    {
        $terakhir = static::where('kode_eksemplar', 'like', 'EKS-%')
            ->orderByRaw('LENGTH(kode_eksemplar) DESC')
            ->orderBy('kode_eksemplar', 'desc')
            ->value('kode_eksemplar');

        $angka = $terakhir ? (int) substr($terakhir, 4) : 0;

        return 'EKS-'.str_pad((string) ($angka + 1), 4, '0', STR_PAD_LEFT);
    }
}
