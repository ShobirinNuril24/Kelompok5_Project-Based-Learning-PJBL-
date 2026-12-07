<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Database\Seeders\KatalogSeeder;
use Database\Seeders\TokoSeeder;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

/**
 * S7: tampilan pelanggan (papan harga, nota, cap, paginasi). R3 (7 Des 2026): katalog dan beranda memakai kartu produk.
 * Menguji markup dan teks yang tampil. Perhitungan, keranjang, dan checkout tetap diuji di CheckoutTest.
 */
class TampilanPelangganTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed([TokoSeeder::class, KatalogSeeder::class]);
        Carbon::setTestNow(Carbon::parse('2026-11-23 08:00', 'Asia/Jakarta')); // Senin, toko buka
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function xpath(string $html): DOMXPath
    {
        $dom = new DOMDocument();
        libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="utf-8" ?>'.$html);
        libxml_clear_errors();

        return new DOMXPath($dom);
    }

    /** Pelanggaran aturan isi <dl>: anak langsung hanya div/dt/dd, dan isi <div> hanya dt/dd. */
    private function pelanggaranDl(string $html): array
    {
        $x = $this->xpath($html);
        $salah = [];
        foreach ($x->query('//dl/*[not(self::div or self::dt or self::dd or self::script or self::template)]') as $n) {
            $salah[] = 'anak <dl> tidak sah: <'.$n->nodeName.'>';
        }
        foreach ($x->query('//dl/div/*[not(self::dt or self::dd or self::script or self::template)]') as $n) {
            $salah[] = 'anak <div> di dalam <dl> tidak sah: <'.$n->nodeName.'>';
        }

        return $salah;
    }

    private function produkTambahan(int $jumlah): void
    {
        $kategori = Category::first();
        for ($i = 1; $i <= $jumlah; $i++) {
            Product::create([
                'category_id' => $kategori->id, 'nama_produk' => "Produk Uji {$i}", 'slug' => "produk-uji-{$i}",
                'deskripsi' => 'Produk uji', 'satuan' => 'Bungkus', 'harga' => 1000 * $i, 'stok' => 5,
                'tersedia' => true, 'is_unggulan' => false, 'is_active' => true,
            ]);
        }
    }

    public function test_cap_pesanan_tercatat_hanya_muncul_sekali_setelah_checkout(): void
    {
        $produk = Product::where('slug', 'beras-pandan-wangi-5-kg')->firstOrFail();
        $this->withSession(['keranjang' => [$produk->id => 1]])->post('/checkout', [
            'nama_pelanggan' => 'Budi', 'no_whatsapp' => '081234567890',
            'metode_pengambilan' => 'Ambil di Toko', 'metode_pembayaran' => 'Tunai',
        ])->assertRedirect();
        $url = route('pesanan.show', Order::firstOrFail()->public_token);

        // Tepat setelah checkout: cap tampil, dan kalimat konfirmasi tetap ada sebagai teks (cap hanya hiasan bagi pembaca layar)
        $html = $this->withSession(['baru' => true])->get($url)->assertOk()
            ->assertSee('Pesanan berhasil dicatat')
            ->assertSee('PESANAN TERCATAT', false)
            ->getContent();
        $this->assertSame(1, $this->xpath($html)->query('//svg[@aria-hidden="true"][.//textpath]')->length);

        // Kontrol negatif: dibuka ulang tanpa penanda sesi, tidak ada cap dan tidak ada kalimat konfirmasi
        $this->get($url)->assertOk()
            ->assertDontSee('PESANAN TERCATAT', false)
            ->assertDontSee('Pesanan berhasil dicatat');
    }

    public function test_paginasi_katalog_berbahasa_indonesia(): void
    {
        $this->produkTambahan(5); // jumlah aktif dari seeder + 5 melebihi satu halaman (12 per halaman)
        $total = Product::where('is_active', true)->count();
        $this->assertGreaterThan(12, $total);

        $this->get('/produk')->assertOk()
            ->assertSee('aria-label="Halaman produk"', false)
            ->assertSee('Menampilkan')->assertSee('1–12', false)->assertSee("dari {$total} produk")
            ->assertSee('Berikutnya')
            ->assertDontSee('Previous')->assertDontSee('Next')->assertDontSee('Showing')->assertDontSee('results');

        $this->get('/produk?page=2')->assertOk()
            ->assertSee("13–{$total}", false)->assertSee('Sebelumnya');

        // Kontrol negatif: kategori kecil tidak memerlukan navigasi halaman
        $this->get('/produk?kategori=tepung')->assertOk()->assertDontSee('aria-label="Halaman produk"', false);
    }

    /** R3 (7 Des 2026): nama disesuaikan; papan harga diganti kartu produk, isi pemeriksaan tidak berubah. */
    public function test_kartu_produk_habis_memakai_tombol_nonaktif(): void
    {
        $this->assertFalse(Product::where('slug', 'bawang-merah-500-g')->value('tersedia')); // data seeder: stok 0

        $x = $this->xpath($this->get('/produk')->assertOk()->getContent());

        $habis = $x->query('//button[@aria-label="Bawang Merah 500 g sedang habis"]');
        $this->assertSame(1, $habis->length);
        $this->assertTrue($habis->item(0)->hasAttribute('disabled'));

        // Kontrol negatif: produk yang ada tombolnya aktif
        $ada = $x->query('//button[@aria-label="Tambah Beras Pandan Wangi 5 kg ke keranjang"]');
        $this->assertSame(1, $ada->length);
        $this->assertFalse($ada->item(0)->hasAttribute('disabled'));
    }

    public function test_detail_produk_habis_dan_ada_memakai_penanda_berbeda(): void
    {
        $this->get('/produk/bawang-merah-500-g')->assertOk()
            ->assertSee('Sedang Habis')->assertDontSee('Tambah ke Keranjang');

        // Kontrol negatif
        $this->get('/produk/beras-pandan-wangi-5-kg')->assertOk()
            ->assertSee('Tambah ke Keranjang')->assertDontSee('Sedang Habis')
            ->assertSee('78.000')
            ->assertSee('foto produk belum tersedia', false); // label kemasan, bukan foto palsu
    }

    public function test_keranjang_dan_checkout_menampilkan_rincian_dan_total_dari_server(): void
    {
        $beras = Product::where('slug', 'beras-pandan-wangi-5-kg')->firstOrFail();   // 78.000
        $tepung = Product::where('slug', 'tepung-terigu-1-kg')->firstOrFail();       // 13.500
        $sesi = ['keranjang' => [$beras->id => 2, $tepung->id => 1]];                // 156.000 + 13.500 = 169.500

        $this->withSession($sesi)->get('/keranjang')->assertOk()
            ->assertSee('156.000')->assertSee('13.500')->assertSee('169.500')
            ->assertSee('Lanjut ke Checkout');

        $this->withSession($sesi)->get('/checkout')->assertOk()
            ->assertSee('Ringkasan pesanan')->assertSee('169.500')
            ->assertSee('Gratis'); // di atas batas gratis ongkir
    }

    public function test_daftar_definisi_hanya_berisi_div_dt_dd(): void
    {
        foreach (['/', '/tentang', '/status-pesanan', '/produk'] as $url) {
            $this->assertSame([], $this->pelanggaranDl($this->get($url)->assertOk()->getContent()), "HTML <dl> tidak sah di {$url}");
        }

        // Kontrol negatif: pemeriksa memang menangkap pola yang pernah salah (penanda titik berupa <span> di dalam <dl>)
        $salah = '<dl><div><dt>Senin</dt><span class="titik"></span><dd>06.00</dd></div><span>x</span></dl>';
        $this->assertCount(2, $this->pelanggaranDl($salah));
    }

    public function test_halaman_pelanggan_tidak_memuat_aset_dari_host_luar(): void
    {
        foreach (['/', '/produk', '/tentang', '/keranjang', '/status-pesanan', '/produk/beras-pandan-wangi-5-kg'] as $url) {
            $x = $this->xpath($this->get($url)->assertOk()->getContent());
            $aset = $x->query('//link[@href]/@href | //script[@src]/@src | //img[@src]/@src | //source[@src]/@src');
            foreach ($aset as $atribut) {
                $this->assertDoesNotMatchRegularExpression('#^(https?:)?//(?!localhost|127\.0\.0\.1)#', $atribut->nodeValue, "aset luar di {$url}: {$atribut->nodeValue}");
            }
        }
    }

    public function test_pencarian_di_dalam_kategori_mempertahankan_kategori(): void
    {
        $x = $this->xpath($this->get('/produk?kategori=tepung')->assertOk()->getContent());
        $this->assertGreaterThanOrEqual(1, $x->query('//form[@role="search" or @action]//input[@type="hidden"][@name="kategori"][@value="tepung"]')->length);

        // Kontrol negatif: di semua kategori tidak ada penanda kategori tersembunyi
        $x = $this->xpath($this->get('/produk')->assertOk()->getContent());
        $this->assertSame(0, $x->query('//input[@type="hidden"][@name="kategori"]')->length);
    }

    /** Pelanggaran urutan judul: tingkat judul tidak boleh melompat lebih dari satu tingkat ke bawah (h1 -> h3). */
    private function pelanggaranUrutanJudul(string $html): array
    {
        $salah = [];
        $sebelumnya = null;
        foreach ($this->xpath($html)->query('//h1 | //h2 | //h3 | //h4 | //h5 | //h6') as $judul) {
            $tingkat = (int) substr($judul->nodeName, 1);
            if ($sebelumnya !== null && $tingkat > $sebelumnya + 1) {
                $salah[] = "h{$sebelumnya} lalu h{$tingkat}: ".trim(preg_replace('/\s+/', ' ', $judul->textContent));
            }
            $sebelumnya = $tingkat;
        }

        return $salah;
    }

    public function test_bilah_info_toko_berada_di_dalam_landmark_bernama(): void
    {
        foreach (['/', '/produk', '/keranjang', '/tentang', '/status-pesanan'] as $url) {
            $x = $this->xpath($this->get($url)->assertOk()->getContent());
            $this->assertSame(1, $x->query('//section[@aria-label="Informasi toko"]')->length, "landmark info toko di {$url}");
            // Teks status toko tidak boleh berada di luar landmark (aturan axe "region")
            $this->assertSame(0, $x->query('//*[contains(text(), "Pesanan online")][not(ancestor::section[@aria-label])]')->length, "teks bilah info di luar landmark di {$url}");
        }
    }

    public function test_nama_tautan_keranjang_memuat_teks_yang_terlihat_dan_jumlahnya(): void
    {
        $beras = Product::where('slug', 'beras-pandan-wangi-5-kg')->firstOrFail();
        foreach ([[[], 0], [['keranjang' => [$beras->id => 2]], 2]] as [$sesi, $jumlah]) {   // lencana = total kuantitas, bukan jumlah baris
            $x = $this->xpath($this->withSession($sesi)->get('/produk')->assertOk()->getContent());
            $tautan = $x->query('//header//a[contains(@href, "/keranjang")]');
            $this->assertSame(1, $tautan->length);
            $nama = $tautan->item(0)->getAttribute('aria-label');
            $teksTerlihat = trim(preg_replace('/\s+/', ' ', $tautan->item(0)->textContent));      // "Keranjang 2"
            // WCAG 2.5.3 (Label in Name): kata yang terlihat harus muncul berurutan di dalam nama aksesibel
            $this->assertMatchesRegularExpression('/^Keranjang, '.$jumlah.' item$/', $nama);
            $this->assertSame("Keranjang {$jumlah}", $teksTerlihat);
            $this->assertStringContainsString(preg_replace('/\s+/', ' ', str_replace(',', '', $teksTerlihat)), str_replace(',', '', $nama));
        }
    }

    public function test_urutan_judul_halaman_pelanggan_tidak_melompat(): void
    {
        $beras = Product::where('slug', 'beras-pandan-wangi-5-kg')->firstOrFail();
        $sesi = ['keranjang' => [$beras->id => 1]];
        foreach (['/', '/produk', '/produk?kategori=tepung', '/produk/beras-pandan-wangi-5-kg', '/keranjang', '/checkout', '/status-pesanan', '/tentang'] as $url) {
            $this->assertSame([], $this->pelanggaranUrutanJudul($this->withSession($sesi)->get($url)->assertOk()->getContent()), "urutan judul di {$url}");
        }

        // Kontrol negatif: pemeriksa menangkap lompatan h1 -> h3 yang pernah ada di katalog
        $this->assertCount(1, $this->pelanggaranUrutanJudul('<h1>Semua produk</h1><h3>Beras</h3>'));
        $this->assertSame([], $this->pelanggaranUrutanJudul('<h1>Semua produk</h1><h2>Daftar produk</h2><h3>Beras</h3><h3>Tepung</h3>'));
    }

    public function test_produk_habis_dibedakan_dengan_warna_token_bukan_opasitas(): void
    {
        $x = $this->xpath($this->get('/produk')->assertOk()->getContent());
        // R3 (7 Des 2026): baris papan harga diganti kartu produk; aturan warna token (bukan opasitas) tetap sama
        $baris = fn (string $label) => $x->query('//article[contains(@class, "kartu-produk")][.//button[@aria-label="'.$label.'"]]')->item(0);

        $habis = $baris('Bawang Merah 500 g sedang habis');
        $ada = $baris('Tambah Beras Pandan Wangi 5 kg ke keranjang');
        $this->assertNotNull($habis);
        $this->assertNotNull($ada);

        foreach (['.//h3', './/*[contains(@class, "harga")]'] as $bagian) {
            $kelasHabis = $x->query($bagian, $habis)->item(0)->getAttribute('class');
            $kelasAda = $x->query($bagian, $ada)->item(0)->getAttribute('class');
            // Opasitas 60% membuat teks 4,16:1 (< 4,5:1); warna token teks-lemah menjaga kontras di kedua mode
            $this->assertStringNotContainsString('opacity-', $kelasHabis);
            $this->assertStringContainsString('text-teks-lemah', $kelasHabis);
            // Kontrol negatif: produk yang ada tidak diredupkan
            $this->assertStringNotContainsString('text-teks-lemah', $kelasAda);
        }
    }
}
