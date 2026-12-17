<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Illuminate\Http\Request;

/** Modul Riwayat Peminjaman: admin melihat semua transaksi, anggota hanya miliknya. */
class RiwayatController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
        ]);

        $riwayat = Peminjaman::with(['anggota', 'admin', 'eksemplar.buku'])
            ->when(! $user->isAdmin(), fn ($q) => $q->where('id_user', $user->id))
            ->when($user->isAdmin() && $request->nama, fn ($q) => $q->whereHas('anggota',
                fn ($a) => $a->where('name', 'like', '%'.$request->nama.'%')))
            ->when($request->dari, fn ($q, $d) => $q->whereDate('tanggal_pinjam', '>=', $d))
            ->when($request->sampai, fn ($q, $s) => $q->whereDate('tanggal_pinjam', '<=', $s))
            ->when($request->status === 'aktif', fn ($q) => $q->aktif())
            ->when($request->status === 'kembali', fn ($q) => $q->whereNotNull('tanggal_kembali'))
            ->orderByDesc('tanggal_pinjam')->orderByDesc('id')
            ->paginate(20)->withQueryString();

        return view('riwayat.index', compact('riwayat'));
    }
}
