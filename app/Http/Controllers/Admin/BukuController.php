<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $buku = Buku::with('kategori')->denganStok()
            ->when($request->q, function ($q, $cari) {
                $q->where(fn ($w) => $w->where('judul', 'like', "%{$cari}%")
                    ->orWhere('penulis', 'like', "%{$cari}%")
                    ->orWhere('isbn', 'like', "%{$cari}%"));
            })
            ->when(array_filter((array) $request->kategori), fn ($q, $id) => $q->whereIn('id_kategori', $id))
            ->orderBy('judul')
            ->paginate(15)->withQueryString();

        $kategori = Kategori::orderBy('kode_klasifikasi')->get();

        return view('admin.buku.index', compact('buku', 'kategori'));
    }

    public function create()
    {
        return view('admin.buku.form', [
            'buku' => new Buku,
            'kategori' => Kategori::orderBy('kode_klasifikasi')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);
        $data['gambar'] = $this->simpanSampul($request);
        $buku = Buku::create($data);

        return redirect()->route('admin.buku.show', $buku)
            ->with('sukses', 'Buku berhasil ditambahkan. Silakan tambahkan eksemplarnya.');
    }

    public function show(Buku $buku)
    {
        $buku->load(['kategori', 'eksemplar' => fn ($q) => $q->orderBy('kode_eksemplar'), 'eksemplar.peminjamanAktif.anggota']);

        return view('admin.buku.show', compact('buku'));
    }

    public function edit(Buku $buku)
    {
        return view('admin.buku.form', [
            'buku' => $buku,
            'kategori' => Kategori::orderBy('kode_klasifikasi')->get(),
        ]);
    }

    public function update(Request $request, Buku $buku)
    {
        $data = $this->validasi($request, $buku);
        if ($request->hasFile('gambar')) {
            $this->hapusSampul($buku);
            $data['gambar'] = $this->simpanSampul($request);
        } elseif ($request->boolean('hapus_gambar')) {
            $this->hapusSampul($buku);
            $data['gambar'] = null;
        } else {
            unset($data['gambar']);
        }
        $buku->update($data);

        return redirect()->route('admin.buku.show', $buku)->with('sukses', 'Data buku berhasil diubah.');
    }

    public function destroy(Buku $buku)
    {
        if ($buku->eksemplar()->exists()) {
            return back()->with('gagal', "Buku \"{$buku->judul}\" tidak bisa dihapus karena masih punya eksemplar. Hapus eksemplarnya terlebih dahulu.");
        }
        $this->hapusSampul($buku);
        $buku->delete();

        return redirect()->route('admin.buku.index')->with('sukses', 'Buku berhasil dihapus.');
    }

    private function validasi(Request $request, ?Buku $buku = null): array
    {
        $request->merge(['isbn' => $request->isbn ? trim($request->isbn) : null]);

        return $request->validate([
            'id_kategori' => ['required', 'exists:kategori,id'],
            'isbn' => ['nullable', 'string', 'max:20', 'regex:/^[0-9Xx\-]+$/', Rule::unique('bukus', 'isbn')->ignore($buku?->id)],
            'judul' => ['required', 'string', 'max:255'],
            'penulis' => ['required', 'string', 'max:255'],
            'penerbit' => ['required', 'string', 'max:255'],
            'tahun_terbit' => ['required', 'integer', 'min:1901', 'max:'.date('Y')],
            'deskripsi' => ['nullable', 'string'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'isbn.regex' => 'ISBN hanya boleh berisi angka, tanda hubung, dan huruf X.',
        ]);
    }

    /** Sampul disimpan langsung di public/uploads/sampul agar tidak perlu storage:link. */
    private function simpanSampul(Request $request): ?string
    {
        if (! $request->hasFile('gambar')) {
            return null;
        }
        $file = $request->file('gambar');
        $nama = Str::uuid().'.'.$file->extension();
        $file->move(public_path('uploads/sampul'), $nama);

        return 'uploads/sampul/'.$nama;
    }

    private function hapusSampul(Buku $buku): void
    {
        if ($buku->gambar && str_starts_with($buku->gambar, 'uploads/')) {
            File::delete(public_path($buku->gambar));
        }
    }
}
