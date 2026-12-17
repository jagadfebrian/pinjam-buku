<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Eksemplar;
use App\Models\Peminjaman;
use App\Models\User;

class DashboardController extends Controller
{
    /** 8 widget ringkasan (Tabel 11) dan panel Pengingat Jatuh Tempo. */
    public function index()
    {
        $widget = [
            'total_buku' => Buku::count(),
            'stok_buku' => Eksemplar::where('status', 'tersedia')->count(),
            'sedang_dipinjam' => Peminjaman::aktif()->count(),
            'terlambat' => Peminjaman::terlambat()->count(),
            'total_anggota' => User::anggota()->count(),
            'peminjam_aktif' => Peminjaman::aktif()->distinct()->count('id_user'),
            'total_peminjaman' => Peminjaman::count(),
            'total_denda' => (float) Peminjaman::sum('denda'),
            'denda_belum_lunas' => (float) Peminjaman::dendaBelumLunas()->sum('denda'),
        ];

        // Diurutkan dari yang paling lama terlambat
        $pengingat = Peminjaman::perluDiingatkan()
            ->with(['anggota', 'eksemplar.buku'])
            ->orderBy('tanggal_jatuh_tempo')
            ->limit(10)
            ->get();
        $jumlahPengingat = Peminjaman::perluDiingatkan()->count();

        return view('admin.dashboard', compact('widget', 'pengingat', 'jumlahPengingat'));
    }
}
