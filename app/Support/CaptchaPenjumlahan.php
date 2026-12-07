<?php

namespace App\Support;

use Illuminate\Contracts\Session\Session;

/**
 * CAPTCHA penjumlahan untuk login admin (keputusan PO 8 Des 2026, menggantikan usulan Turnstile).
 *
 * Soal dibuat di server; jawabannya hanya disimpan di session, tidak pernah dikirim ke peramban.
 * Jawaban sekali pakai: diambil (pull) saat diperiksa, sehingga tidak bisa dipakai ulang.
 * Angka 1–9 agar mudah bagi pemilik toko yang berusia lanjut (jumlah paling besar 18).
 *
 * Batasan: soal berupa teks biasa, jadi bot yang dibuat khusus untuk situs ini bisa menjawabnya.
 * Perlindungan utama tetap pembatas percobaan (RateLimiter) dan password yang kuat.
 */
class CaptchaPenjumlahan
{
    public const KUNCI_SESSION = 'captcha_login';

    public function __construct(private Session $session) {}

    /** Membuat soal baru, menyimpan jawabannya di session, dan mengembalikan teks soal. */
    public function buatSoal(): string
    {
        $a = random_int(1, 9);
        $b = random_int(1, 9);

        $this->session->put(self::KUNCI_SESSION, $a + $b);

        return "{$a} + {$b}";
    }

    /** Memeriksa jawaban lalu menghapus soal dari session (berhasil atau gagal). */
    public function cocok(mixed $jawaban): bool
    {
        $benar = $this->session->pull(self::KUNCI_SESSION);

        // Hanya angka bulat tanpa tanda/desimal/notasi ilmiah ("1e1" ditolak).
        $jawaban = is_int($jawaban) ? (string) $jawaban : $jawaban;

        return is_numeric($benar)
            && is_string($jawaban)
            && ctype_digit(trim($jawaban))
            && (int) trim($jawaban) === (int) $benar;
    }
}
