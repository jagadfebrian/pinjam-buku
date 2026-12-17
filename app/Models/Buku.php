<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Buku extends Model
{
    protected $table = 'bukus';

    protected $fillable = [
        'id_kategori', 'isbn', 'judul', 'penulis', 'penerbit',
        'tahun_terbit', 'deskripsi', 'gambar',
    ];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'id_kategori');
    }

    public function eksemplar(): HasMany
    {
        return $this->hasMany(Eksemplar::class, 'id_buku');
    }

    /**
     * Tambahkan jumlah eksemplar tersedia dan total eksemplar (tanpa yang hilang).
     * Stok tidak disimpan sebagai kolom, tetapi dihitung dari tabel eksemplar.
     */
    public function scopeDenganStok($query)
    {
        return $query->withCount([
            'eksemplar as jumlah_tersedia' => fn ($q) => $q->where('status', 'tersedia'),
            'eksemplar as jumlah_total' => fn ($q) => $q->where('kondisi', '!=', 'hilang'),
        ]);
    }

    public function getSampulUrlAttribute(): ?string
    {
        return $this->gambar ? asset($this->gambar) : null;
    }

    /** Daftar lokasi rak unik dari eksemplar buku ini. */
    public function getLokasiRakAttribute(): string
    {
        $lokasi = $this->eksemplar->pluck('lokasi_rak')->filter()->unique()->values();

        return $lokasi->isEmpty() ? '-' : $lokasi->implode(', ');
    }
}
