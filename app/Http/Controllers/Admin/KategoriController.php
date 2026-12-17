<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index(Request $request)
    {
        $kategori = Kategori::withCount('bukus')
            ->when($request->q, fn ($q, $cari) => $q->where('nama_kategori', 'like', "%{$cari}%")
                ->orWhere('kode_klasifikasi', 'like', "%{$cari}%"))
            ->orderByRaw('kode_klasifikasi IS NULL, kode_klasifikasi')
            ->orderBy('nama_kategori')
            ->paginate(15)->withQueryString();

        return view('admin.kategori.index', compact('kategori'));
    }

    public function create()
    {
        return view('admin.kategori.form', ['kategori' => new Kategori]);
    }

    public function store(Request $request)
    {
        Kategori::create($this->validasi($request));

        return redirect()->route('admin.kategori.index')->with('sukses', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Kategori $kategori)
    {
        return view('admin.kategori.form', compact('kategori'));
    }

    public function update(Request $request, Kategori $kategori)
    {
        $kategori->update($this->validasi($request));

        return redirect()->route('admin.kategori.index')->with('sukses', 'Kategori berhasil diubah.');
    }

    public function destroy(Kategori $kategori)
    {
        if ($kategori->bukus()->exists()) {
            return back()->with('gagal', "Kategori \"{$kategori->nama_kategori}\" tidak bisa dihapus karena masih dipakai buku.");
        }
        $kategori->delete();

        return back()->with('sukses', 'Kategori berhasil dihapus.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100'],
            'kode_klasifikasi' => ['nullable', 'string', 'max:20'],
        ]);
    }
}
