<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\StoreSetting;
use Database\Seeders\KatalogSeeder;
use Database\Seeders\TokoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

// Perubahan 8 Des 2026: nominal pembayaran Transfer/QRIS ditampilkan otomatis dari backend,
// bisa disalin, dan status pembayaran tetap hanya berubah lewat verifikasi admin.
class PembayaranNominalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed([TokoSeeder::class, KatalogSeeder::class]);
        Carbon::setTestNow(Carbon::parse('2026-11-23 08:00', 'Asia/Jakarta')); // Senin, toko buka
        StoreSetting::ambil()->update(['nama_bank' => 'BRI', 'no_rekening' => '1234-5678-90', 'atas_nama_rekening' => 'Pemilik Toko']);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    // Pelanggan ikut mengirim angka total palsu; server tetap memakai harga dari database (2 x Rp 78.000).
    private function pesanTransfer(): Order
    {
        $produk = Product::where('slug', 'beras-pandan-wangi-5-kg')->firstOrFail();
        $this->withSession(['keranjang' => [$produk->id => 2]])->post('/checkout', [
            'nama_pelanggan' => 'Budi',
            'no_whatsapp' => '081234567890',
            'metode_pengambilan' => 'Ambil di Toko',
            'metode_pembayaran' => 'Transfer/QRIS',
            'total_harga' => 1000,
            'jumlah' => 1000,
        ]);

        return Order::firstOrFail();
    }

    public function test_nominal_tagihan_berasal_dari_total_pesanan_bukan_input_pelanggan(): void
    {
        $order = $this->pesanTransfer();

        $this->assertSame(156000, (int) $order->total_harga);
        $this->assertDatabaseHas('payments', ['order_id' => $order->id, 'jumlah' => 156000, 'status' => 'Menunggu']);
        $this->assertSame(156000, $order->nominalTagihan());
    }

    public function test_halaman_pembayaran_menampilkan_nominal_dan_tombol_salin(): void
    {
        $order = $this->pesanTransfer();

        $this->get(route('pesanan.show', $order->public_token))
            ->assertOk()
            ->assertSeeInOrder(['Selesaikan pembayaran', 'Jumlah yang harus dibayar', 'Rp 156.000', 'Salin nominal', '1234-5678-90', 'Salin nomor rekening'])
            ->assertSee("'156000'", false)     // yang disalin: angka polos tanpa titik
            ->assertSee("'1234567890'", false) // nomor rekening tanpa tanda hubung
            ->assertDontSee('Rp 1.000');
    }

    public function test_nominal_tidak_ditampilkan_bila_tagihan_tidak_cocok_dengan_total(): void
    {
        $order = $this->pesanTransfer();
        $order->payments()->update(['jumlah' => 1000]); // simulasi data tidak konsisten

        $this->assertNull($order->fresh()->nominalTagihan());
        $this->get(route('pesanan.show', $order->public_token))
            ->assertOk()
            ->assertSee('Hubungi admin lewat WhatsApp sebelum membayar')
            ->assertDontSee('Jumlah yang harus dibayar')
            ->assertDontSee('Salin nominal');
    }

    public function test_membuka_halaman_pembayaran_tidak_membuat_pesanan_lunas(): void
    {
        $order = $this->pesanTransfer();

        $this->get(route('pesanan.show', $order->public_token))->assertOk();
        $this->get(route('pesanan.show', $order->public_token))->assertOk();

        $order->refresh();
        $this->assertSame('Belum Dibayar', $order->status_pembayaran);
        $this->assertSame('Menunggu Pembayaran', $order->status_pesanan);
        $this->assertDatabaseHas('payments', ['order_id' => $order->id, 'status' => 'Menunggu', 'dibayar_at' => null]);
    }
}
