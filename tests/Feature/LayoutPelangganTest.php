<?php

namespace Tests\Feature;

use App\Models\Product;
use Database\Seeders\KatalogSeeder;
use Database\Seeders\TokoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LayoutPelangganTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();           // tes tidak butuh hasil build Tailwind
        $this->seed(TokoSeeder::class); // header dan footer membaca pengaturan toko
    }

    public function test_beranda_menampilkan_header_dan_footer(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Toko Sepuluh')
            ->assertSee('Cek Status Pesanan')
            ->assertSee('https://wa.me/6281234567890', false)   // nomor 08xx dinormalisasi
            ->assertSee('05.30–11.30 WIB')                       // jadwal dari database (D-5: semua hari sama)
            ->assertDontSee('05.30–11.00 WIB');
    }

    public function test_halaman_menu_bisa_dibuka(): void
    {
        foreach (['/produk', '/keranjang', '/status-pesanan', '/tentang'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_halaman_pelanggan_tidak_memanggil_google_fonts(): void
    {
        // S6: font dimuat dari proyek sendiri, jadi demo tanpa internet tetap sama dan tidak ada permintaan ke pihak luar
        foreach (['/', '/produk', '/tentang'] as $url) {
            $this->get($url)->assertOk()->assertDontSee('fonts.googleapis.com')->assertDontSee('fonts.gstatic.com');
        }
    }

    public function test_produk_tanpa_foto_tampil_label_kemasan_dan_produk_berfoto_tampil_gambar(): void
    {
        $this->seed(KatalogSeeder::class);
        $berfoto = Product::where('slug', 'beras-pandan-wangi-5-kg')->first();
        $berfoto->update(['gambar' => 'produk/contoh.jpg']);

        $html = $this->get('/produk')->assertOk()->getContent();

        $this->assertStringContainsString('storage/produk/contoh.jpg', $html); // produk berfoto memakai <img>
        // S7: produk tanpa foto memakai label kemasan (penanda data-tanpa-foto); produk berfoto tidak boleh ikut berlabel
        $this->assertSame(Product::where('is_active', true)->count() - 1, substr_count($html, 'data-tanpa-foto'));
        $this->assertStringNotContainsString('storage/produk/contoh.jpg" alt="Mie', $html);
    }

    public function test_sampul_kategori_hanya_muncul_saat_kategori_dipilih(): void
    {
        $this->seed(KatalogSeeder::class);

        $this->get('/produk?kategori=tepung')->assertOk()->assertSee('sampul-kategori', false);
        $this->get('/produk')->assertOk()->assertDontSee('sampul-kategori', false);
    }
}
