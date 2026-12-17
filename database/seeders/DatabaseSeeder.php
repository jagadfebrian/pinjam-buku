<?php

namespace Database\Seeders;

use App\Models\Buku;
use App\Models\Eksemplar;
use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

/**
 * Data contoh untuk demo. Tanggal peminjaman dibuat relatif terhadap hari ini,
 * sehingga panel pengingat jatuh tempo selalu berisi contoh kapan pun seeder dijalankan.
 *
 * Catatan: nomor ISBN pada data contoh adalah nomor fiktif (format dan digit cek valid),
 * bukan ISBN asli dari buku tersebut. Ganti dengan data koleksi perpustakaan yang sebenarnya.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ---------- Pengguna ----------
        $admin = User::create(['name' => 'Admin Perpustakaan', 'email' => 'admin@pinjambuku.test', 'password' => 'admin123', 'role' => 'admin']);
        User::create(['name' => 'Siti Rahmawati', 'email' => 'siti@pinjambuku.test', 'password' => 'admin123', 'role' => 'admin']);

        $anggota = [];
        foreach ([
            'budi' => 'Budi Santoso',
            'ani' => 'Ani Lestari',
            'citra' => 'Citra Dewi',
            'dodi' => 'Dodi Pratama',
            'eka' => 'Eka Saputra',
            'fajar' => 'Fajar Nugroho',
            'gita' => 'Gita Permata',
            'hendra' => 'Hendra Wijaya',
        ] as $kunci => $nama) {
            $anggota[$kunci] = User::create([
                'name' => $nama,
                'email' => "{$kunci}@pinjambuku.test",
                'password' => 'anggota123',
                'role' => 'user',
            ]);
        }

        // ---------- Kategori (kelas utama DDC) ----------
        $kat = [];
        foreach ([
            '000' => 'Karya Umum dan Ilmu Komputer',
            '100' => 'Filsafat dan Psikologi',
            '200' => 'Agama',
            '300' => 'Ilmu Sosial',
            '400' => 'Bahasa',
            '500' => 'Sains dan Matematika',
            '600' => 'Teknologi dan Ilmu Terapan',
            '700' => 'Kesenian dan Olahraga',
            '800' => 'Sastra',
            '900' => 'Sejarah dan Geografi',
        ] as $kode => $nama) {
            $kat[$kode] = Kategori::create(['kode_klasifikasi' => $kode, 'nama_kategori' => $nama]);
        }

        // ---------- Buku dan eksemplar ----------
        // [judul, penulis, penerbit, tahun, kode DDC, rak, jumlah eksemplar, deskripsi, pakai ISBN]
        $daftarBuku = [
            ['Laskar Pelangi', 'Andrea Hirata', 'Bentang Pustaka', 2005, '800', 'Rak A-1', 4, 'Kisah sepuluh anak Belitung dan perjuangan mereka bersekolah di SD Muhammadiyah yang serba terbatas.', true],
            ['Bumi Manusia', 'Pramoedya Ananta Toer', 'Lentera Dipantara', 2005, '800', 'Rak A-1', 3, 'Kisah Minke, pemuda pribumi terpelajar, pada masa kolonial Hindia Belanda di awal abad ke-20.', true],
            ['Ronggeng Dukuh Paruk', 'Ahmad Tohari', 'Gramedia Pustaka Utama', 2003, '800', 'Rak A-2', 2, 'Kisah Srintil, ronggeng dari sebuah dukuh kecil, dan Rasus, sahabat masa kecilnya.', true],
            ['Cantik Itu Luka', 'Eka Kurniawan', 'Gramedia Pustaka Utama', 2015, '800', 'Rak A-2', 2, 'Saga keluarga Dewi Ayu yang berlatar sejarah Indonesia dari masa kolonial hingga pascakemerdekaan.', true],
            ['Negeri 5 Menara', 'Ahmad Fuadi', 'Gramedia Pustaka Utama', 2009, '800', 'Rak A-3', 3, 'Perjalanan Alif menuntut ilmu di pondok pesantren dan mimpi besar bersama lima sahabatnya.', true],
            ['Pulang', 'Leila S. Chudori', 'Kepustakaan Populer Gramedia', 2012, '800', 'Rak A-3', 1, 'Kisah para eksil politik Indonesia di Paris dan pencarian makna pulang.', true],
            ['Bumi', 'Tere Liye', 'Gramedia Pustaka Utama', 2014, '800', 'Rak A-4', 3, 'Petualangan Raib, remaja yang bisa menghilang, bersama dua sahabatnya ke dunia paralel.', true],
            ['Clean Code', 'Robert C. Martin', 'Prentice Hall', 2008, '000', 'Rak B-1', 2, 'Panduan menulis kode program yang bersih, mudah dibaca, dan mudah dirawat.', true],
            ['The Pragmatic Programmer', 'Andrew Hunt, David Thomas', 'Addison-Wesley', 1999, '000', 'Rak B-1', 1, 'Kumpulan praktik dan cara berpikir untuk menjadi pengembang perangkat lunak yang lebih baik.', true],
            ['Filosofi Teras', 'Henry Manampiring', 'Penerbit Buku Kompas', 2018, '100', 'Rak B-2', 3, 'Pengenalan filsafat Stoa untuk menghadapi kecemasan dan emosi negatif dalam kehidupan sehari-hari.', true],
            ['Atomic Habits', 'James Clear', 'Gramedia Pustaka Utama', 2019, '100', 'Rak B-2', 2, 'Cara membangun kebiasaan baik dan menghilangkan kebiasaan buruk melalui perubahan kecil.', true],
            ['Rich Dad Poor Dad', 'Robert T. Kiyosaki', 'Gramedia Pustaka Utama', 2016, '300', 'Rak C-1', 2, 'Pelajaran tentang literasi keuangan dari dua sosok ayah dengan cara pandang berbeda.', true],
            ['Kamus Besar Bahasa Indonesia', 'Tim Redaksi KBBI', 'Balai Pustaka', 2008, '400', 'Rak C-2', 2, 'Kamus rujukan baku bahasa Indonesia. Koleksi referensi.', false],
            ['A Brief History of Time', 'Stephen Hawking', 'Bantam Books', 1988, '500', 'Rak C-3', 1, 'Penjelasan populer tentang asal-usul alam semesta, lubang hitam, dan hakikat waktu.', true],
            ['Sapiens: Riwayat Singkat Umat Manusia', 'Yuval Noah Harari', 'Kepustakaan Populer Gramedia', 2017, '900', 'Rak D-1', 2, 'Perjalanan sejarah manusia dari zaman batu hingga revolusi ilmiah dan modern.', true],
            ['Sejarah Indonesia Modern 1200-2008', 'M.C. Ricklefs', 'Serambi Ilmu Semesta', 2008, '900', 'Rak D-1', 1, 'Sejarah Indonesia sejak masuknya Islam hingga era reformasi.', true],
        ];

        $buku = [];
        $nomorIsbn = 1;
        foreach ($daftarBuku as [$judul, $penulis, $penerbit, $tahun, $ddc, $rak, $jumlah, $deskripsi, $pakaiIsbn]) {
            $b = Buku::create([
                'id_kategori' => $kat[$ddc]->id,
                'isbn' => $pakaiIsbn ? $this->isbnContoh($nomorIsbn++) : null,
                'judul' => $judul,
                'penulis' => $penulis,
                'penerbit' => $penerbit,
                'tahun_terbit' => $tahun,
                'deskripsi' => $deskripsi,
            ]);
            for ($i = 0; $i < $jumlah; $i++) {
                Eksemplar::create([
                    'id_buku' => $b->id,
                    'kode_eksemplar' => Eksemplar::kodeBerikutnya(),
                    'lokasi_rak' => $rak,
                    'kondisi' => 'baik',
                    'status' => 'tersedia',
                ]);
            }
            $buku[$judul] = $b;
        }

        // Contoh eksemplar rusak dan hilang
        $buku['Laskar Pelangi']->eksemplar()->orderByDesc('id')->first()->update(['kondisi' => 'rusak', 'status' => 'tidak_tersedia']);
        $buku['Bumi']->eksemplar()->orderByDesc('id')->first()->update(['kondisi' => 'hilang', 'status' => 'tidak_tersedia']);

        // ---------- Peminjaman ----------
        $hari = fn (int $n) => Carbon::today()->addDays($n);
        $lama = (int) config('perpustakaan.lama_pinjam_hari');

        // Riwayat yang sudah dikembalikan (tepat waktu dan terlambat)
        $this->kembali($anggota['eka'], $buku['Filosofi Teras'], $admin, $hari(-60), $hari(-55));
        $this->kembali($anggota['budi'], $buku['Laskar Pelangi'], $admin, $hari(-50), $hari(-44));
        $this->kembali($anggota['gita'], $buku['Negeri 5 Menara'], $admin, $hari(-45), $hari(-35), 'lunas'); // terlambat 3 hari, sudah bayar
        $this->kembali($anggota['ani'], $buku['Bumi Manusia'], $admin, $hari(-40), $hari(-34));
        $this->kembali($anggota['hendra'], $buku['Clean Code'], $admin, $hari(-38), $hari(-30), 'lunas', 1); // diperpanjang
        $this->kembali($anggota['citra'], $buku['Atomic Habits'], $admin, $hari(-30), $hari(-25));
        $this->kembali($anggota['eka'], $buku['Sapiens: Riwayat Singkat Umat Manusia'], $admin, $hari(-28), $hari(-21));
        $this->kembali($anggota['fajar'], $buku['Bumi'], $admin, $hari(-25), $hari(-20));
        $this->kembali($anggota['budi'], $buku['Pulang'], $admin, $hari(-20), $hari(-14));
        $this->kembali($anggota['gita'], $buku['Rich Dad Poor Dad'], $admin, $hari(-18), $hari(-12));
        $this->kembali($anggota['dodi'], $buku['Cantik Itu Luka'], $admin, $hari(-16), $hari(-4), 'belum_lunas'); // terlambat 5 hari, belum bayar
        $this->kembali($anggota['eka'], $buku['Ronggeng Dukuh Paruk'], $admin, $hari(-12), $hari(-6));

        // Pinjaman aktif
        // Budi: 2 pinjaman, salah satunya jatuh tempo besok (seperti rancangan halaman Pinjaman Saya)
        $this->aktif($anggota['budi'], $buku['Bumi Manusia'], $admin, $hari(1 - $lama));
        $this->aktif($anggota['budi'], $buku['Filosofi Teras'], $admin, $hari(-2));
        // Ani: sudah 3 pinjaman (batas maksimal)
        $this->aktif($anggota['ani'], $buku['Laskar Pelangi'], $admin, $hari(-5));
        $this->aktif($anggota['ani'], $buku['Clean Code'], $admin, $hari(-3));
        $this->aktif($anggota['ani'], $buku['Bumi'], $admin, $hari(-1));
        // Citra: terlambat 2 hari
        $this->aktif($anggota['citra'], $buku['Negeri 5 Menara'], $admin, $hari(-2 - $lama));
        // Fajar: jatuh tempo hari ini
        $this->aktif($anggota['fajar'], $buku['Atomic Habits'], $admin, $hari(-$lama));
        // Gita: jatuh tempo 2 hari lagi, sudah pernah diperpanjang
        $this->aktif($anggota['gita'], $buku['Sapiens: Riwayat Singkat Umat Manusia'], $admin, $hari(2 - 2 * $lama), 1);
        // Hendra: terlambat 6 hari
        $this->aktif($anggota['hendra'], $buku['Pulang'], $admin, $hari(-6 - $lama));
    }

    /** ISBN-13 fiktif dengan digit cek yang valid (prefiks 978-602-99999). */
    private function isbnContoh(int $n): string
    {
        $dua = str_pad((string) $n, 2, '0', STR_PAD_LEFT);
        $digit = '97860299999'.$dua;
        $total = 0;
        foreach (str_split($digit) as $i => $d) {
            $total += (int) $d * ($i % 2 === 0 ? 1 : 3);
        }
        $cek = (10 - $total % 10) % 10;

        return "978-602-99999-{$dua}-{$cek}";
    }

    private function eksemplarTersedia(Buku $buku): Eksemplar
    {
        return $buku->eksemplar()->where('status', 'tersedia')->orderBy('id')->firstOrFail();
    }

    private function aktif(User $anggota, Buku $buku, User $admin, Carbon $tglPinjam, int $perpanjangan = 0): void
    {
        $eks = $this->eksemplarTersedia($buku);
        $tempo = $tglPinjam->copy()->addDays(config('perpustakaan.lama_pinjam_hari') + $perpanjangan * config('perpustakaan.lama_perpanjangan_hari'));
        Peminjaman::create([
            'id_user' => $anggota->id, 'id_admin' => $admin->id, 'id_eksemplar' => $eks->id,
            'tanggal_pinjam' => $tglPinjam, 'tanggal_jatuh_tempo' => $tempo,
            'jumlah_perpanjangan' => $perpanjangan, 'denda' => 0, 'status_denda' => 'tidak_ada',
        ]);
        $eks->update(['status' => 'dipinjam']);
    }

    private function kembali(User $anggota, Buku $buku, User $admin, Carbon $tglPinjam, Carbon $tglKembali, ?string $statusDenda = null, int $perpanjangan = 0): void
    {
        $eks = $this->eksemplarTersedia($buku);
        $tempo = $tglPinjam->copy()->addDays(config('perpustakaan.lama_pinjam_hari') + $perpanjangan * config('perpustakaan.lama_perpanjangan_hari'));
        $telat = max(0, (int) $tempo->diffInDays($tglKembali, false));
        $denda = $telat * (int) config('perpustakaan.denda_per_hari');
        Peminjaman::create([
            'id_user' => $anggota->id, 'id_admin' => $admin->id, 'id_eksemplar' => $eks->id,
            'tanggal_pinjam' => $tglPinjam, 'tanggal_jatuh_tempo' => $tempo, 'tanggal_kembali' => $tglKembali,
            'jumlah_perpanjangan' => $perpanjangan, 'denda' => $denda,
            'status_denda' => $denda > 0 ? ($statusDenda ?? 'belum_lunas') : 'tidak_ada',
        ]);
    }
}
