<?php

namespace Tests\Feature;

use App\Models\Buku;
use App\Models\Eksemplar;
use App\Models\Kategori;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Memastikan semua halaman tampil tanpa error dengan data contoh dari seeder. */
class HalamanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_login_dengan_akun_demo(): void
    {
        $this->post('/login', ['email' => 'admin@pinjambuku.test', 'password' => 'admin123'])
            ->assertRedirect(route('home'));
        $this->get('/')->assertRedirect(route('admin.dashboard'));
    }

    public function test_login_salah_ditolak(): void
    {
        $this->post('/login', ['email' => 'admin@pinjambuku.test', 'password' => 'salah'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_semua_halaman_admin_tampil(): void
    {
        $admin = User::where('email', 'admin@pinjambuku.test')->first();
        $buku = Buku::first();
        $eks = Eksemplar::first();

        foreach ([
            route('admin.dashboard'), route('admin.kategori.index'), route('admin.kategori.create'),
            route('admin.kategori.edit', Kategori::first()), route('admin.buku.index'), route('admin.buku.create'),
            route('admin.buku.show', $buku), route('admin.buku.edit', $buku), route('admin.eksemplar.index'),
            route('admin.eksemplar.create'), route('admin.eksemplar.edit', $eks), route('admin.eksemplar.label', ['buku' => $buku->id]),
            route('admin.peminjaman.index'), route('admin.peminjaman.index', ['tab' => 'denda']),
            route('admin.peminjaman.create'), route('riwayat.index'), route('admin.member.index'),
            route('admin.member.create'), route('katalog.index'), route('katalog.show', $buku),
        ] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }

        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertSee('Pengingat Jatuh Tempo')->assertSee('Terlambat 2 hari');
    }

    public function test_halaman_anggota_tampil_dengan_pengingat(): void
    {
        $budi = User::where('email', 'budi@pinjambuku.test')->first();

        $this->actingAs($budi)->get(route('pinjaman-saya.index'))
            ->assertOk()->assertSee('jatuh tempo besok')->assertSee('2 / 3');
        $this->actingAs($budi)->get(route('katalog.index', ['q' => 'Laskar']))
            ->assertOk()->assertSee('Laskar Pelangi')->assertDontSee('Filosofi Teras');
        $this->actingAs($budi)->get(route('riwayat.index'))->assertOk()->assertDontSee('Ani Lestari');
    }

    public function test_info_anggota_dan_cek_eksemplar_json(): void
    {
        $admin = User::where('email', 'admin@pinjambuku.test')->first();
        $ani = User::where('email', 'ani@pinjambuku.test')->first();

        $this->actingAs($admin)->getJson(route('admin.peminjaman.info-anggota', $ani))
            ->assertJson(['pinjaman_aktif' => 3, 'boleh_meminjam' => false]);
        $this->actingAs($admin)->getJson(route('admin.peminjaman.cek-eksemplar', ['kode' => 'EKS-0001']))
            ->assertJson(['ditemukan' => true]);
    }

    public function test_kategori_yang_dipakai_tidak_bisa_dihapus(): void
    {
        $admin = User::where('email', 'admin@pinjambuku.test')->first();
        $sastra = Kategori::where('kode_klasifikasi', '800')->first();

        $this->actingAs($admin)->delete(route('admin.kategori.destroy', $sastra))->assertSessionHas('gagal');
        $this->assertModelExists($sastra);
    }

    public function test_tambah_buku_dengan_sampul_lalu_tambah_eksemplar(): void
    {
        $admin = User::where('email', 'admin@pinjambuku.test')->first();

        $this->actingAs($admin)->post(route('admin.buku.store'), [
            'id_kategori' => Kategori::first()->id, 'isbn' => '978-602-03-1234-5', 'judul' => 'Buku Uji',
            'penulis' => 'Penulis Uji', 'penerbit' => 'Penerbit Uji', 'tahun_terbit' => 2024,
            'gambar' => \Illuminate\Http\UploadedFile::fake()->image('sampul.jpg'),
        ])->assertSessionHas('sukses');
        $buku = Buku::where('judul', 'Buku Uji')->first();
        $this->assertNotNull($buku->gambar);
        $this->assertFileExists(public_path($buku->gambar));

        $this->actingAs($admin)->post(route('admin.eksemplar.store'), [
            'id_buku' => $buku->id, 'jumlah' => 3, 'lokasi_rak' => 'Rak E-1', 'kondisi' => 'baik',
        ])->assertSessionHas('sukses');
        $this->assertSame(3, $buku->eksemplar()->where('status', 'tersedia')->count());

        // ISBN ganda ditolak
        $this->actingAs($admin)->post(route('admin.buku.store'), [
            'id_kategori' => Kategori::first()->id, 'isbn' => '978-602-03-1234-5', 'judul' => 'Lain',
            'penulis' => 'X', 'penerbit' => 'Y', 'tahun_terbit' => 2024,
        ])->assertSessionHasErrors('isbn');

        // bersihkan file uji
        \Illuminate\Support\Facades\File::delete(public_path($buku->gambar));
    }

    public function test_form_dimuat_sebagai_modal_lewat_ajax(): void
    {
        $admin = User::where('email', 'admin@pinjambuku.test')->first();

        $this->actingAs($admin)->get(route('admin.kategori.create'), ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk()->assertSee('modal-header', false)->assertSee('name="_modal"', false)->assertDontSee('<html', false);
        $this->actingAs($admin)->get(route('admin.kategori.create'))
            ->assertOk()->assertSee('<html', false)->assertDontSee('name="_modal"', false);
    }

    public function test_filter_kategori_bisa_lebih_dari_satu(): void
    {
        $admin = User::where('email', 'admin@pinjambuku.test')->first();
        $sains = Kategori::where('kode_klasifikasi', '500')->first();
        $filsafat = Kategori::where('kode_klasifikasi', '100')->first();

        $this->actingAs($admin)->get(route('admin.buku.index', ['kategori' => [$sains->id, $filsafat->id]]))
            ->assertOk()->assertSee('A Brief History of Time')->assertSee('Filosofi Teras')->assertDontSee('Laskar Pelangi');
        $this->actingAs($admin)->get(route('katalog.index', ['kategori' => [$sains->id]]))
            ->assertOk()->assertSee('A Brief History of Time')->assertDontSee('Filosofi Teras');
    }
}
