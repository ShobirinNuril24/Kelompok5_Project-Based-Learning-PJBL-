# PROJECT_STATE.md
# PJBL Kelompok 5: Sistem Informasi Pemesanan dan Persiapan Barang UMKM Toko 10

> **Status:** Draft awal, diperbarui berdasarkan master konsolidasi v0.2 dan bukti terminal sampai 26 November 2026.  
> **Tujuan:** Mencatat kondisi proyek, keputusan, bukti, gap, risiko, dan langkah berikutnya.  
> **Batas:** Dokumen ini bukan pernyataan bahwa aplikasi sudah selesai atau siap produksi.

## 0. Pembaruan status 7 Desember 2026

> Bagian 1 dan seterusnya dicatat berdasarkan bukti sampai 26 November 2026 dan bersifat historis. Bagian ini mencatat kondisi yang terverifikasi pada 7 Desember 2026.

- **[FACT]** Branch kerja: `fix/s7-s8-desain-pelanggan`. Commit `3699087` (`feat: complete customer interface S6-S8`) dan `b3ab440` (`fix(admin): kontras mode gelap, ...`) berada di atas `218af56` (Merge S5). Branch ini sudah di-merge ke `main` pada 7 Des 2026 (commit merge `2b2954f`, `--no-ff`) dan di-push ke `origin/main`. Baris `main` di bagian 1 (`b1de291`) sudah tertinggal.
- **[TESTED]** `php artisan test` dijalankan pengguna dua kali pada 7 Desember 2026: **88 passed (529 assertions)**, durasi sekitar 8 detik. Hasil 48 tests di bagian 2.2 sudah tidak berlaku.
- **[TESTED]** Audit browser pelanggan: 5 viewport (360, 390, 768, 1366, 1440 px) x 7 halaman, mode terang dan gelap. Hasil: 0 overflow horizontal, 0 teks gagal kontras WCAG 2.2 AA (1.4.3). Tinjauan screenshot 360/768 px: **[TESTED]** sebagian (Beranda, Produk, Checkout 360 px; Produk dan Pesanan admin 768 px); halaman lain belum dilihat secara visual.
- **[IMPLEMENTED]** Tercakup dalam commit `b3ab440`: `--teks-lemah` admin terang menjadi `#646A63` dan penghapusan mapping `sayur` pada `ikon-kategori.blade.php`.
- **[TESTED]** Audit admin (hanya baca) 7 Des 2026: 8 halaman x 3 viewport (360, 768, 1366 px) x terang/gelap. Mode terang: 0 kegagalan kontras, 0 overflow, tiap halaman 1 `h1`, semua isian berlabel. Mode gelap: 2 temuan nyata, belum diperbaiki: (1) teks "Belum ada QRIS" `text-teks-lemah` pada kotak `bg-white` di `admin/pengaturan/edit.blade.php` (rasio 2,59:1); (2) angka hitungan di chip filter aktif `/admin/pesanan` memakai `opacity-70` pada latar `#1F6B49` (rasio 4,07:1, batas 4,5:1). Catatan keterbacaan: label sidebar 11px dan header tabel 12px. Status: **[IMPLEMENTED]** 7 Des 2026 (belum di-commit): `admin/pengaturan/edit.blade.php` (latar `bg-kartu` saat QRIS kosong, `bg-white` saat ada gambar), `admin/pesanan/index.blade.php` (`opacity-70` menjadi `opacity-90`, 2 tempat), `layouts/admin.blade.php` (label grup sidebar `text-[11px]` menjadi `text-xs`). **[TESTED]** di browser: 0 kegagalan kontras mode terang dan gelap pada `/admin`, `/admin/pesanan`, `/admin/produk`, `/admin/pengaturan` di 360 dan 1366 px. **[NOT TESTED]** `php artisan test` setelah perubahan ini (perlu dijalankan pengguna). Angka di lingkaran urutan status pada dashboard masih 11px.
- **[IMPLEMENTED]** Gambar QRIS toko diunggah lewat Pengaturan Toko pada 7 Des 2026 (hanya kode QR, dipangkas dari poster dan diubah menjadi PNG 1-bit 563x563 px, 2.338 byte). **[TESTED]** isi kode hasil pangkasan sama dengan gambar asli (diuji dengan pembaca QR), dan file yang disajikan server memiliki SHA-256 sama dengan file uji. **[TESTED]** pemindaian dengan aplikasi DANA (screenshot pengguna, 7 Des 2026 pukul 10.19): kode terbaca, merchant tampil "Toko bahrus 10" (DANA, Kota Surabaya), dan aplikasi meminta jumlah pembayaran (QRIS statis). Pembayaran tidak dilanjutkan dan tidak ada bukti transaksi. **[NOT TESTED]** tampilan QRIS pada halaman pesanan pelanggan (belum ada pesanan Transfer/QRIS). Catatan: nama merchant pada QRIS tidak sama dengan nama toko di aplikasi; perlu konfirmasi pemilik. Data tersimpan di database dan `storage/app/public/qris`, bukan di repository.
- **[FACT]** Temuan tata letak 7 Des 2026: pada lebar sekitar 768 px (tidak pada 820 px ke atas) tabel pesanan admin (780 px) berada dalam wadah 735 px ber-`overflow-hidden`, sehingga tombol Detail terpotong 25 px. Perbaikan: pembungkus tabel di `admin/pesanan/index.blade.php` diberi `overflow-x-auto`. Status: **[IMPLEMENTED]** (belum di-commit); **[NOT TESTED]** ulang oleh `php artisan test`.
- **[OPEN]** Produk "Bawang Merah 500 g" memakai foto beberapa orang (data unggahan, bukan kode); perlu diganti dengan foto produk sebelum demo.
- **[REPORTED BY USER]** 7 Des 2026: pengguna melaporkan semua tugas manual sudah dikerjakan (foto produk, pemindaian QRIS, dan uji manual lainnya). Rincian hasil tidak dilampirkan, jadi tidak dicatat sebagai **[TESTED]**; bukti (screenshot atau catatan) perlu dilampirkan sebelum dipakai di laporan.
- **[DECISION]** Jam tutup Jumat 11.00 dikonfirmasi pengguna pada 7 Des 2026 (sumber: pernyataan pengguna; catatan konfirmasi pemilik toko belum dilampirkan). Nama merchant QRIS "Toko bahrus 10" versus nama toko di aplikasi: hasil konfirmasi belum dilaporkan.
- **[DECISION]** Merge ke `main` ditahan sampai audit admin, pengujian responsive, dan pemeriksaan regresi selesai. **[IMPLEMENTED]** Syarat terpenuhi, merge dilakukan 7 Des 2026 dengan **[TESTED]** `php artisan test` di `main`: 88 passed (529 assertions). Belum diuji: pemindaian QRIS dengan aplikasi pembayaran nyata dan tampilan QRIS sisi pelanggan.
- **[IMPLEMENTED]** Area klik tautan nama produk diperbesar (`-my-1.5 inline-block py-1.5`) di `kartu-produk`, `baris-produk`, dan `keranjang/index` (commit `14907b4`, merge `e248af5`, 7 Des 2026). **[TESTED]** tinggi tautan di Beranda 21 px menjadi sekitar 35 px, tinggi dokumen tetap 6519 px, `php artisan test` 88 passed. Ini perbaikan pencegahan, bukan kegagalan WCAG 2.5.8 yang terbukti (pengecualian jarak antar target belum diukur). Catatan metode: pengukuran sebelum webfont selesai dimuat sempat menghasilkan 33 px yang keliru; ukur setelah `document.fonts.ready`. **[IMPLEMENTED]** tautan WhatsApp di footer (20 px menjadi sekitar 38 px, tinggi dokumen tetap) di commit `76391f9`, merge `8b2badb`; **[TESTED]** `php artisan test` 88 passed di `main`.
- **[DECISION]** "Bawang Merah 500 g" di seeder katalog dipertahankan: diperlakukan sebagai bumbu dapur, bukan sayur (keputusan pengguna, 7 Des 2026). Tidak ada perubahan kode.
- **[DECISION]** Nomor WhatsApp toko yang tampil publik berasal dari tabel `store_settings` (model `StoreSetting`), bukan dari kode. Nomor placeholder pada `TokoSeeder` tidak diganti karena dipakai sebagai fixture tes (`LayoutPelangganTest`, `AdminPesananTest`) dan seeder hanya berlaku pada database baru. Nomor asli diisi lewat Admin > Pengaturan Toko, sehingga tidak tersimpan di repository. Status: **[IMPLEMENTED]** lewat Pengaturan Toko pada 7 Des 2026 dan **[TESTED]** di halaman publik (Tentang menampilkan nomor baru dan tautan `wa.me` memakai awalan 62). Perubahan ada di database lokal, bukan di repository.

## 1. Identitas dan fase proyek

- **Nama proyek:** Sistem Informasi Pemesanan dan Persiapan Barang UMKM Toko 10.
- **Repository:** `ShobirinNuril24/Kelompok5_Project-Based-Learning-PJBL-`
- **Branch utama:** `main`
- **Commit terbaru yang diketahui (per 26 Nov 2026):** `b1de291` — `test: secure isolated testing environment`. Kondisi 7 Des 2026: lihat bagian 0.
- **Fase:** **Phase 09 — Engineering Transition & Controlled Execution**
- **Fokus saat ini:** menjaga lingkungan pengujian tetap terisolasi, mengaudit kondisi engineering berdasarkan bukti, menutup gap prioritas, lalu melakukan implementasi terkontrol.
- **Status produk:** masih dalam pengembangan. **Jangan menyatakan siap produksi.**

## 2. Ringkasan bukti terbaru

### 2.1 Git

**[TESTED]** Berdasarkan output PowerShell yang diberikan pada 26 November 2026:

- Commit `b1de291` berhasil dibuat.
- Commit berhasil dikirim ke `origin/main`.
- `main` lokal dan `origin/main` menunjuk commit yang sama.
- `git status` menyatakan branch lokal up to date dengan `origin/main`.
- Empat file masuk ke commit:
  - `.gitignore`
  - `composer.lock`
  - `phpunit.xml`
  - `tests/Feature/AdminManajemenTest.php`

**[NOT TRACKED]** `composer.lock.backup-20261126` masih menjadi file untracked lokal. File ini tidak masuk commit dan tidak boleh ditambahkan secara tidak sengaja.

### 2.2 PHPUnit

**[TESTED]** Pengguna menjalankan seluruh test suite dan memberikan hasil terakhir:

- **48 tests passed**
- **237 assertions**
- Durasi yang dilaporkan: **5,55 detik**

Hasil ini membuktikan test suite yang tersedia lulus pada lingkungan saat dijalankan. Hasil ini **tidak** membuktikan semua requirement sudah diuji, aplikasi sepenuhnya aman, atau aplikasi siap produksi.

### 2.3 Isolasi database pengujian

**[TESTED]** Bukti terminal sebelumnya menunjukkan Laravel runtime menggunakan:

- `APP_ENV=testing`
- `DB_CONNECTION=mysql`
- Database `toko_sepuluh_test`
- User `toko10_test@127.0.0.1`

Akun tersebut memiliki hak pada database pengujian, bukan hak global. Database utama `toko_sepuluh_db` harus tetap dilindungi.

**[DECISION]** Jangan menjalankan operasi destruktif seperti `migrate:fresh`, reset, truncate, atau penghapusan data pada database utama. Test suite hanya boleh diarahkan ke database pengujian yang terisolasi.

## 3. Baseline teknis yang tercatat

**[RECORDED — NEEDS REVALIDATION]** Master konsolidasi v0.2 mencatat baseline:

- Laravel 12
- PHP `^8.2`
- MySQL/MariaDB melalui XAMPP
- Blade, CSS, JavaScript
- VS Code
- Git/GitHub

Audit repository sebelumnya mencatat Composer lock Laravel `12.72.0`, PHPUnit `11.5.58`, Vite 7, Tailwind CSS 4, dan Alpine.js 3. Versi aktual perlu diverifikasi kembali dari repository bila dependency berubah.

**[FACT — KOREKSI BASELINE 7 Des 2026]** Baseline "Vanilla CSS" pada master v0.2 tidak sesuai kondisi repository. Hasil pembacaan `composer.json`, `composer.lock`, `package.json`, `package-lock.json`, dan `resources/css/app.css` di folder `PJBL_Kelompok5_CANONICAL`:

| Komponen | Kondisi aktual (terverifikasi dari file) |
|---|---|
| Framework | Laravel `12.72.0` (`composer.lock`; syarat `^12.0`) |
| Bahasa | PHP `^8.2` (`composer.json`) |
| Styling | Tailwind CSS `4.3.5` melalui `@tailwindcss/vite` `4.3.5`; token tema di `resources/css/app.css` (`@theme`) |
| Interaksi | Alpine.js `3.17.5` |
| Build | Vite `7.3.8` dengan `laravel-vite-plugin` `2.1.0` |
| Font | `@fontsource-variable/plus-jakarta-sans` dan `@fontsource-variable/bodoni-moda` (disimpan lokal); halaman admin memakai Inter |
| Pengujian | PHPUnit `11.5.58` |

**[DECISION]** Tailwind CSS 4 tetap dipertahankan sebagai styling proyek (keputusan pemilik proyek, 7 Des 2026). Pemakaian Tailwind sudah ada sejak commit fondasi `30c7061`. Tabel ini hanya mencatat versi dan stack; tidak ada klaim bahwa seluruh fitur telah diuji.

**[TESTED — HISTORICAL ENVIRONMENT CHECK]** Pemeriksaan sebelumnya menunjukkan Composer 2.11.3, PHP CLI Herd 8.4.16, `composer check-platform-reqs` berhasil, dan `php artisan --version` dapat dijalankan. Ini adalah bukti pemeriksaan lingkungan pada saat itu, bukan jaminan kondisi komputer tidak berubah.

## 4. Konteks bisnis dan masalah

**[RECORDED]** Toko 10 berada di Pasar Pagesangan, Surabaya. Produk yang tercatat meliputi sembako, kebutuhan sehari-hari, dan bahan kue.

**[RECORDED]** Pemesanan historis dilakukan melalui pembelian langsung dan WhatsApp, termasuk pelanggan berulang yang telah memiliki nomor WhatsApp toko.

**[RECORDED]** Salah satu pain point utama yang dicatat adalah perhitungan total ketika harga produk berubah.

**[DRAFT] Problem statement:** Pelanggan membutuhkan proses pemesanan yang mudah dan transparan. Pemilik/admin membutuhkan data pesanan yang konsisten, total yang benar berdasarkan harga terkini, pemeriksaan ketersediaan barang, dan proses persiapan yang lebih terstruktur.

**[NEEDS VALIDATION]** Volume pesanan, frekuensi kesalahan total, durasi proses, kerugian, penghematan waktu, dan dampak bisnis belum boleh dinyatakan sebagai angka tanpa pengukuran atau bukti wawancara.

## 5. Baseline scope produk

**[RECORDED — HISTORICAL MVP SCOPE]** Cakupan yang pernah dibahas:

- Katalog publik dan detail produk.
- Keranjang dan checkout guest.
- Validasi data checkout, produk aktif, harga, stok, dan jam operasional.
- Penyimpanan order dan order items.
- Nomor pesanan unik dan ringkasan pesanan.
- Pemeriksaan status pesanan.
- Login dan dashboard admin.
- Pemeriksaan/pengelolaan pesanan serta perubahan status.
- Kontak pelanggan secara manual melalui WhatsApp `wa.me`.
- Pembayaran cash, transfer, atau QRIS dengan verifikasi manual.
- Pickup atau delivery setelah aturan operasional ditetapkan.

**[RECORDED — DEFERRED / NOT BASELINE MVP]** Akun pelanggan, OTP, WhatsApp Business API, pesan WhatsApp otomatis, payment gateway, GPS/live tracking, dan otomasi stok penuh bukan bagian dari baseline MVP atau masih ditunda.

Cakupan di atas adalah baseline historis, bukan bukti bahwa semua fitur sudah diimplementasikan. Status implementasi harus ditentukan dari source code, database, dan pengujian aktual.

## 6. Prinsip dan keputusan engineering

**[DECISION / TECHNICAL BASELINE]**

1. Input dari browser/client dianggap tidak tepercaya.
2. Server menjadi sumber kebenaran untuk harga, total, waktu, stok, dan validasi.
3. Penyimpanan order dan order items harus atomik menggunakan database transaction.
4. Snapshot nama produk, harga, kuantitas, dan subtotal disimpan pada item pesanan.
5. Kegagalan penyimpanan harus memicu rollback yang sesuai.
6. Nomor pesanan harus unik.
7. Status pesanan dan status pembayaran dibedakan.
8. Proses fulfillment tetap manual sesuai kemampuan operasional toko.
9. Hindari overengineering dan fitur di luar MVP tanpa bukti kebutuhan serta persetujuan.

Prinsip ini belum otomatis membuktikan implementasi. Setiap poin harus dicocokkan dengan kode, schema, dan test.

## 7. Business rules yang masih pending

**[PENDING / NEEDS VALIDATION]** Master konsolidasi mencatat keputusan berikut yang perlu divalidasi dengan pemilik toko dan dicatat dalam `BUSINESS_RULES.md` serta `DECISION_LOG.md`.

| ID | Area | Keputusan yang belum final |
|---|---|---|
| HOURS-01 | Jam checkout | Checkout hanya saat toko buka atau menerima order 24 jam dengan antrean setelah jam tutup |
| PICKUP-01 | Tenggat pickup | Dua hari, hari kalender berikutnya sebelum tutup, atau 24 jam |
| PICKUP-02 | Hari tutup | Apakah tenggat bergeser saat toko tutup |
| DELIVERY-01 | Zona delivery | Pagesangan–Sepanjang atau Pagesangan/Kebonsari/Jambangan |
| DELIVERY-02 | Biaya delivery | Rumus dan nominal biaya di bawah ambang gratis |
| DELIVERY-03 | Ambang gratis | Rp50.000 dengan aturan `>` atau `>=` |
| STOCK-01 | Model stok | Manual atau otomatis |
| STOCK-02 | Satuan | Unit produk dan kuantitas bulat/pecahan |
| STOCK-03 | Pengurangan stok | Waktu pengurangan dan penanganan order bersamaan |
| PAY-01/02 | DP | Apakah pesanan besar memerlukan DP dan bagaimana nominal dihitung |

Register master juga mencatat keputusan lain tentang pembayaran, pembatalan, substitusi barang, perubahan order, status, privasi, retensi data, dan recovery. Jangan menghapus isu tersebut hanya karena belum masuk tabel ringkas ini.

## 8. Status area pekerjaan

| Area | Status |
|---|---|
| Master konsolidasi v0.2 | [AVAILABLE] Dokumen kerja tersedia |
| Rekomendasi UX | [ACCEPTED — REPORTED] Dilaporkan diterima; bukan bukti desain/implementasi final |
| Business rules | [INCOMPLETE] Konflik dan keputusan pending |
| Requirements dan acceptance criteria | [NEEDS WORK] Perlu ID dan traceability |
| Riset UI/UX eksternal | [NOT VERIFIED] Bukti komparatif belum lengkap |
| Sitemap, wireframe, prototype, design system | [NOT VERIFIED FINAL] |
| Repository/source audit | [PARTIAL] Audit terdahulu tersedia; perlu audit ulang terarah |
| Database schema/ERD | [NEEDS VALIDATION] Cocokkan migration, model, constraint, dan database |
| Automated test suite | [TESTED] 48/48 lulus pada eksekusi terakhir yang dilaporkan |
| Cakupan test terhadap seluruh requirement | [NOT VERIFIED] |
| Security review menyeluruh | [NOT TESTED] |
| Backup dan restore exercise | [NOT VERIFIED] |
| Deployment, rollback, monitoring | [NOT VERIFIED] |
| Laporan akademik | [NEEDS WORK] Harus berbasis bukti aktual |
| Portfolio dan metrik dampak | [NEEDS WORK] |

## 9. Risiko utama

1. **Business rules belum lengkap.** Implementasi aturan operasional sebelum validasi dapat menghasilkan proses yang tidak sesuai kondisi toko.
2. **Test pass bukan jaminan kelengkapan.** 48 test yang lulus hanya mencakup skenario yang tersedia di suite.
3. **Security belum diaudit menyeluruh.** Perlu review autentikasi, otorisasi, guest order lookup, rate limiting, validasi, XSS, CSRF, session, dan perlindungan data.
4. **Backup/restore belum terbukti.** Backup tanpa uji pemulihan belum cukup.
5. **Deployment belum diverifikasi.** Jangan menyebut aplikasi production-ready.
6. **Bukti riset dan UX belum lengkap.** Rekomendasi yang diterima tidak sama dengan usability test atau desain final.
7. **Data dampak bisnis belum tersedia.** Jangan membuat klaim penghematan waktu, penurunan kesalahan, atau kenaikan omzet tanpa baseline dan pengukuran.

## 10. Prioritas kerja berikutnya

### P0 — Read-only audit dan governance

- Audit struktur repository, dependencies, routes, controllers, models, migrations, views, middleware, tests, dan konfigurasi yang relevan.
- Cocokkan database schema aktual dengan model dan migration.
- Audit status dokumen governance yang sudah tersedia.
- Pertahankan database utama; jangan melakukan perubahan destruktif.
- Identifikasi bukti untuk setiap klaim implementasi dan test.

### P0 — Validasi business rules

- Prioritaskan jam checkout, zona/biaya delivery, barang tidak tersedia, perubahan harga, pembayaran, konfirmasi pesanan, transisi status, dan status lookup.
- Catat hasil sebagai fakta wawancara, keputusan owner, asumsi, atau proposal. Jangan mencampurnya.

### P1 — Requirements dan design traceability

- Turunkan kebutuhan menjadi requirement ID, priority, dan acceptance criteria.
- Hubungkan problem → requirement → business rule → design → implementation → test.
- Audit user journey, flowchart, sitemap, wireframe, design system, prototype, dan usability evidence.

### P1 — Engineering, QA, dan security

- Buat test matrix berdasarkan requirement.
- Review validasi server-side, transaction, snapshot harga, idempotency/double submit, authorization, status transition, dan privacy.
- Perbaiki gap secara incremental setelah rencana disetujui.

### P2 — Release dan impact

- Siapkan deployment, HTTPS, konfigurasi environment, backup schedule, retention, restore test, rollback, dan monitoring.
- Susun demo, laporan akademik, README/portfolio, serta metrik baseline dan setelah implementasi.

## 11. Aturan pembaruan dokumen

Setiap pembaruan `PROJECT_STATE.md` harus:

- Menyertakan tanggal pembaruan.
- Memisahkan [FACT], [DECISION], [ASSUMPTION], [PROPOSAL], [IMPLEMENTED], [TESTED], [NOT TESTED], [NOT IMPLEMENTED], [BLOCKED], dan [NEEDS VALIDATION].
- Menyebut bukti yang diperiksa, bukan hanya kesimpulan.
- Tidak mengklaim file telah diubah, test dijalankan, atau fitur selesai tanpa bukti.
- Mencatat commit yang relevan jika perubahan sudah masuk Git.
- Memperbarui risiko, dependency, dan prioritas bila ada perubahan scope.

---

**Catatan status awal:** Dokumen ini dibuat sebagai baseline governance. Sebelum dianggap sebagai sumber status resmi repository, lakukan review isi, cocokkan dengan kondisi repo terbaru, lalu tambahkan ke Git melalui commit terpisah setelah mendapat persetujuan.
