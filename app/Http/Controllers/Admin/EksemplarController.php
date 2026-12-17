<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Eksemplar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class EksemplarController extends Controller
{
    public function index(Request $request)
    {
        $eksemplar = Eksemplar::with(['buku', 'peminjamanAktif.anggota'])
            ->when($request->q, function ($q, $cari) {
                $q->where(fn ($w) => $w->where('kode_eksemplar', 'like', "%{$cari}%")
                    ->orWhere('lokasi_rak', 'like', "%{$cari}%")
                    ->orWhereHas('buku', fn ($b) => $b->where('judul', 'like', "%{$cari}%")));
            })
            ->when(array_filter((array) $request->status), fn ($q, $s) => $q->whereIn('status', $s))
            ->when(array_filter((array) $request->kondisi), fn ($q, $k) => $q->whereIn('kondisi', $k))
            ->when($request->buku, fn ($q, $id) => $q->where('id_buku', $id))
            ->orderBy('kode_eksemplar')
            ->paginate(20)->withQueryString();

        return view('admin.eksemplar.index', compact('eksemplar'));
    }

    public function create(Request $request)
    {
        return view('admin.eksemplar.create', [
            'buku' => Buku::orderBy('judul')->get(),
            'idBuku' => $request->buku,
            'kodeBerikutnya' => Eksemplar::kodeBerikutnya(),
        ]);
    }

    /** Bisa menambah beberapa eksemplar sekaligus untuk satu judul (kode dibuat otomatis berurutan). */
    public function store(Request $request)
    {
        $data = $request->validate([
            'id_buku' => ['required', 'exists:bukus,id'],
            'jumlah' => ['required', 'integer', 'min:1', 'max:50'],
            'kode_eksemplar' => ['nullable', 'string', 'max:30', 'regex:/^[A-Za-z0-9\-]+$/', 'unique:eksemplar,kode_eksemplar'],
            'lokasi_rak' => ['nullable', 'string', 'max:50'],
            'kondisi' => ['required', Rule::in(Eksemplar::KONDISI)],
        ], [
            'kode_eksemplar.regex' => 'Kode eksemplar hanya boleh huruf, angka, dan tanda hubung (agar bisa dicetak sebagai barcode).',
        ]);

        $data += ['kode_eksemplar' => null, 'lokasi_rak' => null];

        if ($data['kode_eksemplar'] && $data['jumlah'] > 1) {
            return back()->withInput()->withErrors(['kode_eksemplar' => 'Kode manual hanya bisa dipakai untuk 1 eksemplar. Kosongkan kode agar dibuat otomatis.']);
        }

        $dibuat = DB::transaction(function () use ($data) {
            $ids = [];
            for ($i = 0; $i < $data['jumlah']; $i++) {
                $ids[] = Eksemplar::create([
                    'id_buku' => $data['id_buku'],
                    'kode_eksemplar' => strtoupper($data['kode_eksemplar'] ?: Eksemplar::kodeBerikutnya()),
                    'lokasi_rak' => $data['lokasi_rak'],
                    'kondisi' => $data['kondisi'],
                    'status' => Eksemplar::statusDariKondisi($data['kondisi']),
                ])->id;
            }

            return $ids;
        });

        return redirect()->route('admin.buku.show', $data['id_buku'])
            ->with('sukses', count($dibuat).' eksemplar berhasil ditambahkan.')
            ->with('label_baru', $dibuat);
    }

    public function edit(Eksemplar $eksemplar)
    {
        return view('admin.eksemplar.edit', [
            'eksemplar' => $eksemplar->load('buku'),
            'buku' => Buku::orderBy('judul')->get(),
        ]);
    }

    public function update(Request $request, Eksemplar $eksemplar)
    {
        $data = $request->validate([
            'kode_eksemplar' => ['required', 'string', 'max:30', 'regex:/^[A-Za-z0-9\-]+$/', Rule::unique('eksemplar', 'kode_eksemplar')->ignore($eksemplar->id)],
            'lokasi_rak' => ['nullable', 'string', 'max:50'],
            'kondisi' => ['required', Rule::in(Eksemplar::KONDISI)],
        ], [
            'kode_eksemplar.regex' => 'Kode eksemplar hanya boleh huruf, angka, dan tanda hubung.',
        ]);
        $data['kode_eksemplar'] = strtoupper($data['kode_eksemplar']);

        // Status sirkulasi diatur otomatis. Eksemplar yang sedang dipinjam tetap "dipinjam".
        if ($eksemplar->status !== 'dipinjam') {
            $data['status'] = Eksemplar::statusDariKondisi($data['kondisi']);
        }
        $eksemplar->update($data);

        return redirect()->route('admin.buku.show', $eksemplar->id_buku)->with('sukses', 'Data eksemplar berhasil diubah.');
    }

    public function destroy(Eksemplar $eksemplar)
    {
        if ($eksemplar->peminjaman()->exists()) {
            return back()->with('gagal', "Eksemplar {$eksemplar->kode_eksemplar} tidak bisa dihapus karena sudah punya riwayat peminjaman. Ubah kondisinya menjadi rusak/hilang saja.");
        }
        $eksemplar->delete();

        return back()->with('sukses', 'Eksemplar berhasil dihapus.');
    }

    /** Halaman cetak label kode eksemplar (barcode Code 39). */
    public function label(Request $request)
    {
        $eksemplar = Eksemplar::with('buku')
            ->when($request->ids, fn ($q, $ids) => $q->whereIn('id', (array) $ids))
            ->when($request->buku, fn ($q, $id) => $q->where('id_buku', $id))
            ->orderBy('kode_eksemplar')
            ->get();

        return view('admin.eksemplar.label', compact('eksemplar'));
    }
}
