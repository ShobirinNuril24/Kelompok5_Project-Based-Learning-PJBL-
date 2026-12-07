<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\CaptchaPenjumlahan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class LoginAdminTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Mengirim form login dengan soal CAPTCHA yang jawabannya diketahui.
     * Session diisi seperti setelah halaman login dibuka (jawaban 7).
     */
    private function kirimLogin(array $data, string $jawabanCaptcha = '7'): TestResponse
    {
        return $this->withSession([CaptchaPenjumlahan::KUNCI_SESSION => 7])
            ->post('/admin/login', $data + ['captcha' => $jawabanCaptcha]);
    }

    public function test_tamu_diarahkan_ke_halaman_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/pesanan')->assertRedirect('/admin/login');
    }

    public function test_halaman_login_menampilkan_soal_penjumlahan_dan_jawaban_hanya_di_session(): void
    {
        $respons = $this->get('/admin/login')->assertOk();

        $jawaban = session(CaptchaPenjumlahan::KUNCI_SESSION);
        $this->assertIsInt($jawaban);
        $this->assertGreaterThanOrEqual(2, $jawaban);
        $this->assertLessThanOrEqual(18, $jawaban);

        // Soal yang tampil sama dengan jawaban yang disimpan.
        preg_match('/Berapa hasil (\d) \+ (\d)\?/', $respons->getContent(), $cocok);
        $this->assertCount(3, $cocok, 'Soal penjumlahan tidak ditemukan di halaman.');
        $this->assertSame($jawaban, (int) $cocok[1] + (int) $cocok[2]);

        // Jawaban tidak ikut dikirim ke peramban (tidak ada input tersembunyi berisi jawaban).
        $respons->assertDontSee('type="hidden" name="captcha"', false);
        $respons->assertSee('name="captcha"', false);
    }

    public function test_admin_bisa_login_dengan_email(): void
    {
        $admin = User::factory()->create(['password' => 'rahasia123']);

        $this->kirimLogin(['login' => $admin->email, 'password' => 'rahasia123'])
            ->assertRedirect('/admin/pesanan');

        $this->assertAuthenticatedAs($admin);
    }

    public function test_admin_bisa_login_dengan_username(): void
    {
        $admin = User::factory()->create(['username' => 'admin10', 'password' => 'rahasia123']);

        $this->kirimLogin(['login' => 'admin10', 'password' => 'rahasia123'])
            ->assertRedirect('/admin/pesanan');

        $this->assertAuthenticatedAs($admin);
    }

    public function test_alur_lengkap_buka_halaman_lalu_jawab_soal(): void
    {
        $admin = User::factory()->create(['password' => 'rahasia123']);

        $this->get('/admin/login');
        $jawaban = (string) session(CaptchaPenjumlahan::KUNCI_SESSION);

        $this->post('/admin/login', ['login' => $admin->email, 'password' => 'rahasia123', 'captcha' => $jawaban])
            ->assertRedirect('/admin/pesanan');

        $this->assertAuthenticatedAs($admin);
    }

    public function test_login_gagal_dengan_password_salah(): void
    {
        $admin = User::factory()->create();

        $this->kirimLogin(['login' => $admin->email, 'password' => 'salah'])
            ->assertSessionHasErrors('login');

        $this->assertGuest();
    }

    public function test_captcha_salah_ditolak_walaupun_password_benar(): void
    {
        $admin = User::factory()->create(['password' => 'rahasia123']);

        $this->kirimLogin(['login' => $admin->email, 'password' => 'rahasia123'], '8')
            ->assertSessionHasErrors('captcha')
            ->assertSessionHasInput('login', $admin->email);

        $this->assertGuest();
    }

    public function test_captcha_kosong_atau_bukan_angka_ditolak(): void
    {
        $admin = User::factory()->create(['password' => 'rahasia123']);

        foreach (['', 'tujuh', '7.0', '1e1', '-7'] as $jawaban) {
            $this->kirimLogin(['login' => $admin->email, 'password' => 'rahasia123'], $jawaban)
                ->assertSessionHasErrors('captcha');
        }

        $this->assertGuest();
    }

    public function test_tanpa_soal_di_session_login_ditolak(): void
    {
        // POST langsung tanpa membuka halaman login (misalnya skrip bot).
        $admin = User::factory()->create(['password' => 'rahasia123']);

        $this->post('/admin/login', ['login' => $admin->email, 'password' => 'rahasia123', 'captcha' => '7'])
            ->assertSessionHasErrors('captcha');

        $this->assertGuest();
    }

    public function test_jawaban_captcha_hanya_berlaku_sekali(): void
    {
        $admin = User::factory()->create(['password' => 'rahasia123']);

        // Percobaan pertama memakai soal (password salah), soal lalu dihapus dari session.
        $this->kirimLogin(['login' => $admin->email, 'password' => 'salah']);
        $this->assertNull(session(CaptchaPenjumlahan::KUNCI_SESSION));

        // Jawaban yang sama dikirim ulang tanpa membuka halaman lagi: ditolak.
        $this->post('/admin/login', ['login' => $admin->email, 'password' => 'rahasia123', 'captcha' => '7'])
            ->assertSessionHasErrors('captcha');

        $this->assertGuest();
    }

    public function test_login_dikunci_setelah_5_kali_gagal(): void
    {
        $admin = User::factory()->create(['password' => 'rahasia123']);

        for ($i = 0; $i < 5; $i++) {
            $this->kirimLogin(['login' => $admin->email, 'password' => 'salah']);
        }

        // Percobaan ke-6 ditolak walaupun password dan CAPTCHA benar.
        $this->kirimLogin(['login' => $admin->email, 'password' => 'rahasia123'])
            ->assertSessionHasErrors('login');

        $this->assertGuest();
    }

    public function test_captcha_salah_ikut_dihitung_ke_batas_percobaan(): void
    {
        $admin = User::factory()->create(['password' => 'rahasia123']);

        for ($i = 0; $i < 5; $i++) {
            $this->kirimLogin(['login' => $admin->email, 'password' => 'rahasia123'], '99');
        }

        $this->kirimLogin(['login' => $admin->email, 'password' => 'rahasia123'])
            ->assertSessionHasErrors('login');

        $this->assertGuest();
    }
}
