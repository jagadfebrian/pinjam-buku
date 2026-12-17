<?php

/*
|--------------------------------------------------------------------------
| Aturan Peminjaman (Tabel 5 dokumen desain)
|--------------------------------------------------------------------------
| Nilai di bawah bisa diubah sesuai kebijakan perpustakaan tanpa mengubah
| kode program. Setelah mengubah, jalankan: php artisan config:clear
*/

return [
    // Maksimal eksemplar yang boleh dipinjam (belum dikembalikan) per anggota
    'maks_pinjaman_aktif' => 3,

    // Lama peminjaman (hari). Jatuh tempo = tanggal pinjam + nilai ini
    'lama_pinjam_hari' => 7,

    // Maksimal berapa kali satu pinjaman boleh diperpanjang
    'maks_perpanjangan' => 1,

    // Tambahan hari setiap kali diperpanjang
    'lama_perpanjangan_hari' => 7,

    // Denda keterlambatan per hari per eksemplar (Rupiah)
    'denda_per_hari' => 1000,

    // Pengingat jatuh tempo mulai H-berapa
    'pengingat_hari' => 2,
];
