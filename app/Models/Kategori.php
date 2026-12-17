<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kategori extends Model
{
    protected $table = 'kategori';

    protected $fillable = ['nama_kategori', 'kode_klasifikasi'];

    public function bukus(): HasMany
    {
        return $this->hasMany(Buku::class, 'id_kategori');
    }

    /** Contoh: "800 - Sastra" */
    public function getLabelAttribute(): string
    {
        return $this->kode_klasifikasi
            ? $this->kode_klasifikasi.' - '.$this->nama_kategori
            : $this->nama_kategori;
    }
}
