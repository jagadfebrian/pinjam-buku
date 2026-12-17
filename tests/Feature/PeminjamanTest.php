<?php

namespace Tests\Feature;

use App\Models\Buku;
use App\Models\Eksemplar;
use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Pengujian aturan peminjaman sesuai Tabel 5 dokumen desain. */
class PeminjamanTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $anggota;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-12-09');
        $this->admin = User::factory()->admin()->create();
        $this->anggota = User::factory()->create();
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function eksemplar(string $kode, string $status = 'tersedia', string $kondisi = 'baik'): Eksemplar
    {
        $kategori = Kategori::firstOrCreate(['nama_kategori' => 'Sastra', 'kode_klasifikasi' => '800']);
        $buku = Buku::create(['id_kategori' => $kategori->id, 'judul' => "Buku {$kode}", 'penulis' => 'Penulis',
            'penerbit' => 'Penerbit', 'tahun_terbit' => 2020]);

        return Eksemplar::create(['id_buku' => $buku->id, 'kode_eksemplar' => $kode, 'lokasi_rak' => 'Rak A-1',
            'kondisi' => $kondisi, 'status' => $status]);
    }

    private function pinjam(string $kode, ?User $anggota = null, string $tanggal = '2026-12-09')
    {
        return $this->actingAs($this->admin)->from(route('admin.peminjaman.create'))->post(route('admin.peminjaman.store'), [
            'id_user' => ($anggota ?? $this->anggota)->id,
            'kode_eksemplar' => $kode,
            'tanggal_pinjam' => $tanggal,
        ]);
    }

    public function test_peminjaman_berhasil_dan_jatuh_tempo_otomatis_7_hari(): void
    {
        $eks = $this->eksemplar('EKS-0001');

        $this->pinjam('EKS-0001')->assertSessionHas('sukses');

        $p = Peminjaman::first();
        $this->assertSame('2026-12-16', $p->tanggal_jatuh_tempo->toDateString());
        $this->assertSame($this->admin->id, $p->id_admin);
        $this->assertSame('dipinjam', $eks->fresh()->status);
    }

    public function test_ditolak_jika_sudah_meminjam_3_eksemplar(): void
    {
        foreach (['EKS-0001', 'EKS-0002', 'EKS-0003', 'EKS-0004'] as $kode) {
            $this->eksemplar($kode);
        }
        $this->pinjam('EKS-0001');
        $this->pinjam('EKS-0002');
        $this->pinjam('EKS-0003');

        $this->pinjam('EKS-0004')->assertSessionHasErrors('peminjaman');
        $this->assertSame(3, Peminjaman::count());
        $this->assertSame('tersedia', Eksemplar::where('kode_eksemplar', 'EKS-0004')->value('status'));
    }

    public function test_ditolak_jika_eksemplar_sedang_dipinjam_atau_tidak_ditemukan(): void
    {
        $this->eksemplar('EKS-0001', 'dipinjam');
        $this->eksemplar('EKS-0002', 'tidak_tersedia', 'rusak');

        $this->pinjam('EKS-0001')->assertSessionHasErrors('peminjaman');
        $this->pinjam('EKS-0002')->assertSessionHasErrors('peminjaman');
        $this->pinjam('EKS-9999')->assertSessionHasErrors('peminjaman');
        $this->assertSame(0, Peminjaman::count());
    }

    public function test_ditolak_jika_punya_pinjaman_terlambat(): void
    {
        $this->eksemplar('EKS-0001');
        $this->eksemplar('EKS-0002');
        $this->pinjam('EKS-0001', tanggal: '2026-11-25'); // jatuh tempo 02-12, sudah terlambat

        $this->pinjam('EKS-0002')->assertSessionHasErrors('peminjaman');
    }

    public function test_pengembalian_terlambat_menghitung_denda_dan_memblokir_pinjaman_baru(): void
    {
        $eks = $this->eksemplar('EKS-0001');
        $this->eksemplar('EKS-0002');
        $this->pinjam('EKS-0001', tanggal: '2026-11-30'); // jatuh tempo 07-12
        $p = Peminjaman::first();

        $this->actingAs($this->admin)->post(route('admin.peminjaman.kembalikan', $p))->assertSessionHas('sukses');

        $p->refresh();
        $this->assertSame('2026-12-09', $p->tanggal_kembali->toDateString());
        $this->assertEquals(2000, $p->denda); // terlambat 2 hari x Rp1.000
        $this->assertSame('belum_lunas', $p->status_denda);
        $this->assertSame('tersedia', $eks->fresh()->status);

        // Denda belum lunas -> tidak boleh meminjam
        $this->pinjam('EKS-0002')->assertSessionHasErrors('peminjaman');

        // Setelah ditandai lunas -> boleh meminjam lagi
        $this->actingAs($this->admin)->post(route('admin.peminjaman.lunas', $p));
        $this->assertSame('lunas', $p->fresh()->status_denda);
        $this->pinjam('EKS-0002')->assertSessionHas('sukses');
    }

    public function test_pengembalian_tepat_waktu_tanpa_denda(): void
    {
        $this->eksemplar('EKS-0001');
        $this->pinjam('EKS-0001', tanggal: '2026-12-05');
        $p = Peminjaman::first();

        $this->actingAs($this->admin)->post(route('admin.peminjaman.kembalikan', $p));

        $this->assertEquals(0, $p->fresh()->denda);
        $this->assertSame('tidak_ada', $p->fresh()->status_denda);
    }

    public function test_anggota_bisa_perpanjang_sekali_saja(): void
    {
        $this->eksemplar('EKS-0001');
        $this->pinjam('EKS-0001', tanggal: '2026-12-05'); // jatuh tempo 12-12
        $p = Peminjaman::first();

        $this->actingAs($this->anggota)->post(route('pinjaman-saya.perpanjang', $p))->assertSessionHas('sukses');
        $p->refresh();
        $this->assertSame('2026-12-19', $p->tanggal_jatuh_tempo->toDateString());
        $this->assertSame(1, $p->jumlah_perpanjangan);

        $this->actingAs($this->anggota)->post(route('pinjaman-saya.perpanjang', $p))->assertSessionHasErrors('peminjaman');
        $this->assertSame('2026-12-19', $p->fresh()->tanggal_jatuh_tempo->toDateString());
    }

    public function test_perpanjangan_ditolak_jika_sudah_lewat_jatuh_tempo(): void
    {
        $this->eksemplar('EKS-0001');
        $this->pinjam('EKS-0001', tanggal: '2026-12-01'); // jatuh tempo 08-12
        $p = Peminjaman::first();

        $this->actingAs($this->anggota)->post(route('pinjaman-saya.perpanjang', $p))->assertSessionHasErrors('peminjaman');
        $this->assertSame(0, $p->fresh()->jumlah_perpanjangan);
    }

    public function test_perpanjangan_tepat_pada_hari_jatuh_tempo_diperbolehkan(): void
    {
        $this->eksemplar('EKS-0001');
        $this->pinjam('EKS-0001', tanggal: '2026-12-02'); // jatuh tempo 09-12 = hari ini
        $p = Peminjaman::first();

        $this->actingAs($this->anggota)->post(route('pinjaman-saya.perpanjang', $p))->assertSessionHas('sukses');
    }

    public function test_anggota_tidak_bisa_perpanjang_pinjaman_orang_lain(): void
    {
        $this->eksemplar('EKS-0001');
        $this->pinjam('EKS-0001');
        $lain = User::factory()->create();

        $this->actingAs($lain)->post(route('pinjaman-saya.perpanjang', Peminjaman::first()))->assertForbidden();
    }

    public function test_hak_akses_berdasarkan_role(): void
    {
        $this->actingAs($this->anggota)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($this->anggota)->get(route('pinjaman-saya.index'))->assertOk();
        $this->actingAs($this->anggota)->get(route('katalog.index'))->assertOk();
        $this->actingAs($this->admin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($this->admin)->get(route('pinjaman-saya.index'))->assertForbidden();
        auth()->logout();
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }
}
