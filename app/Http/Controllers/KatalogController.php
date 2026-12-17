<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;

/** Modul Katalog Buku: pencarian berdasarkan judul, penulis, ISBN, dengan filter kategori. */
class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $buku = Buku::with(['kategori', 'eksemplar'])->denganStok()
            ->when($request->q, function ($q, $cari) {
                $q->where(fn ($w) => $w->where('judul', 'like', "%{$cari}%")
                    ->orWhere('penulis', 'like', "%{$cari}%")
                    ->orWhere('isbn', 'like', "%{$cari}%"));
            })
            ->when(array_filter((array) $request->kategori), fn ($q, $id) => $q->whereIn('id_kategori', $id))
            ->orderBy('judul')
            ->paginate(12)->withQueryString();

        return view('katalog.index', [
            'buku' => $buku,
            'kategori' => Kategori::orderBy('kode_klasifikasi')->get(),
            'totalJudul' => Buku::count(),
        ]);
    }

    public function show(Buku $buku)
    {
        $buku->load(['kategori', 'eksemplar' => fn ($q) => $q->where('kondisi', '!=', 'hilang')->orderBy('kode_eksemplar'),
            'eksemplar.peminjamanAktif']);
        $buku->loadCount([
            'eksemplar as jumlah_tersedia' => fn ($q) => $q->where('status', 'tersedia'),
            'eksemplar as jumlah_total' => fn ($q) => $q->where('kondisi', '!=', 'hilang'),
        ]);

        return view('katalog.show', compact('buku'));
    }
}
