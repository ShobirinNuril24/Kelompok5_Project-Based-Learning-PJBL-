<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\StoreSetting;
use Database\Seeders\KatalogSeeder;
use Database\Seeders\TokoSeeder;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

/**
 * S8: keterbacaan halaman pelanggan.
 * - Jam di footer dan halaman Tentang diringkas: hari berurutan yang jamnya sama digabung.
 * - Tidak ada teks di bawah 14 px; satuan dan status di papan harga minimal 16 px.
 * Ukuran yang benar-benar tampil diukur di browser (bukti S8); tes ini menjaga markup dan CSS sumbernya.
 */
class KeterbacaanPelangganTest extends TestCase
{
    use RefreshDatabase;

    /** Kelas ukuran Tailwind di bawah 14 px: text-xs (12 px) dan text-[Npx] dengan N < 14. */
    private const KELAS_KECIL = '/(?<![\w-])(?:[a-z0-9]+:)*text-(?:xs|\[(?:[0-9]|1[0-3])(?:\.\d+)?px\])(?![\w-])/';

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

    /** Baris jadwal [label, jam] dari <dl> yang ditunjuk XPath. */
    private function barisJadwal(string $html, string $xpathDl): array
    {
        $dom = new DOMDocument();
        libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="utf-8" ?>'.$html);
        libxml_clear_errors();
        $x = new DOMXPath($dom);

        $baris = [];
        foreach ($x->query($xpathDl.'/div') as $div) {
            $baris[] = [trim($x->query('dt', $div)->item(0)->textContent), trim($x->query('dd', $div)->item(0)->textContent)];
        }

        return $baris;
    }

    private function jadwalFooter(): array
    {
        return $this->barisJadwal($this->get('/')->assertOk()->getContent(), '//footer//dl');
    }

    private function jadwalTentang(): array
    {
        return $this->barisJadwal($this->get('/tentang')->assertOk()->getContent(), '//section[@aria-labelledby="judul-jam"]//dl');
    }

    private function aturJadwal(array $perHari): void
    {
        StoreSetting::firstOrFail()->update(['jadwal_operasional' => $perHari]);
        // 'toko' terikat scoped (AppServiceProvider). Dalam satu tes, instance aplikasi dipakai ulang antar-request,
        // jadi pengaturan lama harus dilepas agar request berikutnya membaca jadwal baru (di produksi tiap request mulai baru).
        $this->app->forgetScopedInstances();
    }

    private function buka(string $buka, string $tutup): array
    {
        return ['open' => $buka, 'close' => $tutup, 'is_open' => true];
    }

    public function test_jadwal_seragam_diringkas_menjadi_setiap_hari_di_footer_dan_tentang(): void
    {
        // Seeder D-5: tujuh hari 05.30–11.30
        $harapan = [['Setiap hari', '05.30–11.30 WIB']];
        $this->assertSame($harapan, $this->jadwalFooter());
        $this->assertSame($harapan, $this->jadwalTentang());
    }

    public function test_jadwal_campuran_hanya_menggabungkan_hari_berurutan_yang_jamnya_sama(): void
    {
        $pagi = $this->buka('05:30', '11:30');
        $tutup = ['open' => '05:30', 'close' => '11:30', 'is_open' => false];
        $this->aturJadwal([
            'monday' => $pagi, 'tuesday' => $tutup, 'wednesday' => $pagi, 'thursday' => $pagi, 'friday' => $pagi,
            'saturday' => $this->buka('06:00', '10:00'), 'sunday' => $tutup,
        ]);

        // Senin dan Rabu–Jumat punya jam sama tetapi tidak berurutan: tidak boleh digabung. Selasa dan Minggu sama-sama Tutup: juga tidak.
        $harapan = [
            ['Senin', '05.30–11.30 WIB'],
            ['Selasa', 'Tutup'],
            ['Rabu–Jumat', '05.30–11.30 WIB'],
            ['Sabtu', '06.00–10.00 WIB'],
            ['Minggu', 'Tutup'],
        ];
        $this->assertSame($harapan, $this->jadwalFooter());
        $this->assertSame($harapan, $this->jadwalTentang());
    }

    public function test_jadwal_kosong_atau_hari_hilang_tampil_tutup_tanpa_error(): void
    {
        $this->aturJadwal([]);
        $this->assertSame([['Setiap hari', 'Tutup']], $this->jadwalFooter());

        // Hanya Sabtu yang diisi: hari lain dianggap Tutup (perilaku sama dengan tampilan sebelum S8)
        $this->aturJadwal(['saturday' => $this->buka('06:00', '10:00')]);
        $this->assertSame([['Senin–Jumat', 'Tutup'], ['Sabtu', '06.00–10.00 WIB'], ['Minggu', 'Tutup']], $this->jadwalFooter());
    }

    public function test_halaman_pelanggan_tidak_memakai_kelas_teks_di_bawah_14px(): void
    {
        $produk = Product::where('slug', 'beras-pandan-wangi-5-kg')->firstOrFail();
        $keranjang = ['keranjang' => [$produk->id => 1]];
        $this->withSession($keranjang)->post('/checkout', [
            'nama_pelanggan' => 'Budi', 'no_whatsapp' => '081234567890',
            'metode_pengambilan' => 'Ambil di Toko', 'metode_pembayaran' => 'Tunai',
        ])->assertRedirect();
        $pesanan = route('pesanan.show', Order::firstOrFail()->public_token);

        $halaman = [
            '/' => [], '/produk' => [], '/produk?kategori=tepung' => [], '/produk/'.$produk->slug => [],
            '/keranjang' => $keranjang, '/checkout' => $keranjang, '/status-pesanan' => [], '/tentang' => [],
            $pesanan => ['baru' => true], // dengan cap "Pesanan tercatat"
        ];
        foreach ($halaman as $url => $sesi) {
            $html = $this->withSession($sesi)->get($url)->assertOk()->getContent();
            preg_match_all('/class="([^"]*)"/', $html, $m);
            $kecil = preg_grep(self::KELAS_KECIL, $m[1]);
            $this->assertSame([], array_values($kecil), "Kelas teks di bawah 14 px di {$url}");
        }

        // Kontrol negatif: pola memang menangkap kelas kecil, termasuk varian responsif, dan tidak salah menangkap 14 px ke atas
        $this->assertSame(1, preg_match(self::KELAS_KECIL, 'a text-xs b'));
        $this->assertSame(1, preg_match(self::KELAS_KECIL, 'sm:text-[13px]'));
        $this->assertSame(0, preg_match(self::KELAS_KECIL, 'text-[14px] text-sm text-[15px] text-xs-lebar'));
    }

    /**
     * R1 redesain (7 Des 2026, keputusan PO D-UX-2): menggantikan test_css_cap_tag_dan_rp_tidak_di_bawah_14px.
     * Tes lama hanya memeriksa tiga aturan (.cap, .tag-pilihan, .harga .rp) di app.css. Stylesheet kini dipecah
     * (token, dasar, komponen, lama) dan kelas cap/papan harga akan dipensiunkan, jadi kontraknya diperluas:
     * TIDAK ADA aturan di resources/css/*.css yang mengecilkan teks di bawah 14 px, lewat @apply maupun font-size.
     */
    public function test_stylesheet_tidak_mengecilkan_teks_di_bawah_14px(): void
    {
        $berkas = glob(resource_path('css/*.css'));
        $this->assertGreaterThanOrEqual(4, count($berkas), 'Berkas stylesheet tidak ditemukan');

        foreach ($berkas as $f) {
            $this->assertSame([], $this->ukuranKecilDiCss(file_get_contents($f)), 'Teks < 14 px di '.basename($f));
        }

        // Kontrol negatif: pemeriksa menangkap keempat bentuk pelanggaran, dan tidak salah menangkap 14 px ke atas
        $this->assertCount(4, $this->ukuranKecilDiCss('.a { @apply text-xs; } .b { font-size: 12px; } .c { font-size: max(.4em, 12px); } .d { font-size: .75rem; }'));
        $this->assertSame([], $this->ukuranKecilDiCss('.a { @apply sm:text-sm; } .b { font-size: 14px; } .c { font-size: max(.4em, 14px); } .d { font-size: 1.375rem; } .e { font-size: .9em; } /* @apply text-xs; */'));
    }

    /** @return list<string> pelanggaran yang ditemukan */
    private function ukuranKecilDiCss(string $css): array
    {
        $css = preg_replace('#/\*.*?\*/#s', '', $css);
        $hasil = [];

        preg_match_all('/@apply\s+([^;]+);/', $css, $m);
        foreach ($m[1] as $kelas) {
            if (preg_match(self::KELAS_KECIL, $kelas)) {
                $hasil[] = '@apply '.trim(preg_replace('/\s+/', ' ', $kelas));
            }
        }

        preg_match_all('/font-size:\s*([^;}]+)/', $css, $m);
        foreach ($m[1] as $nilai) {
            $nilai = trim($nilai);
            if (preg_match('/max\([^,]+,\s*([\d.]+)px\)/', $nilai, $x)) {
                $px = (float) $x[1];
            } elseif (preg_match('/^([\d.]+)px$/', $nilai, $x)) {
                $px = (float) $x[1];
            } elseif (preg_match('/^([\d.]+)rem$/', $nilai, $x)) {
                $px = (float) $x[1] * 16;
            } else {
                continue; // em, %, var(): relatif terhadap induk, tidak bisa dinilai dari stylesheet saja
            }
            if ($px < 14) {
                $hasil[] = 'font-size: '.$nilai;
            }
        }

        return $hasil;
    }

    /**
     * R3 redesain (7 Des 2026, keputusan PO D-UX-2): menggantikan test_satuan_dan_status_di_papan_harga_minimal_16px.
     * Papan harga bertitik (.b-meta) diganti kartu produk; kontrak keterbacaan sama: baris satuan dan status
     * di SETIAP kartu (beranda dan katalog) minimal 16 px, tidak memakai text-sm atau lebih kecil.
     */
    public function test_satuan_dan_status_di_kartu_produk_minimal_16px(): void
    {
        foreach (['/', '/produk'] as $url) {
            $html = $this->get($url)->assertOk()->getContent();
            $jumlah = preg_match_all('/class="kartu-meta ([^"]*)"/', $html, $m);
            $this->assertGreaterThan(0, $jumlah, "Baris satuan dan status kartu tidak ditemukan di {$url}");
            foreach ($m[1] as $kelas) {
                $this->assertStringContainsString('text-base', $kelas);
                $this->assertDoesNotMatchRegularExpression('/(?<![\w-])text-(sm|xs)(?![\w-])/', $kelas);
            }
        }
    }
}
