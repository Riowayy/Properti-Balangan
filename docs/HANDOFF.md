# Handoff Properti Sewaan Balangan

## Status per 6 Desember 2026

Commit baseline P03 terakhir yang tercatat adalah `8721a23` di `main`. Workspace kini mencakup P01, P02, P03, P04, dan P05. [P01 beranda](../DESIGN.md#p01--beranda) ada di `/`, [P02 katalog publik](../DESIGN.md#p02--katalog-properti) di `/katalog`, [P03 detail properti](../DESIGN.md#p03--detail-properti) di `/katalog/{id}`, [P04 Tentang Kami](../DESIGN.md#p04--tentang-kami) di `/tentang-kami`, dan [P05 Panduan](../DESIGN.md#p05--panduan) di `/panduan`. Halaman berbagi navbar, footer, serta tema terang atau Neutral Dark. Form P01 meneruskan kata kunci, kategori, kecamatan, dan periode ke P02. Enam kartu P01 tetap berupa contoh tampilan; P02 dan P03 membaca penawaran dari database.

[Audit M5.6](IMPLEMENTATION_PLAN.md#audit-final-fondasi-m56) mengonfirmasi gerbang M4, isolasi database, RBAC, model, relasi, Policies, dan `admin:create`. Pengguna sudah memverifikasi login admin pengembangan.

### Riwayat tahap

| Tahap | Hasil | Commit |
|---|---|---|
| M3.1–M3.3 | Audit lingkungan dan dokumentasi. Sinkronisasi keputusan stack, alur desain memakai gambar referensi dan DESIGN.md, serta kewajiban review untuk semua perubahan penawaran pemilik. Git diinisialisasi dan baseline dokumen serta skill proyek dicatat. | `ed8fff0` |
| M4.1 | Scaffold Laravel 13 tanpa starter kit diintegrasikan setelah menjaga baseline proyek. | `51c6c03` |
| M4.2 | Livewire 4, maryUI 2, Tailwind CSS 4 dan daisyUI 5 terintegrasi dengan Vite bawaan. Alpine dimuat dari Livewire. | `20edb8f` |
| M4.3 | MariaDB `utf8mb4` disiapkan untuk database pengembangan dan pengujian dengan akun serta hak akses terpisah. | `150838c` |
| M4.4 | Build, regresi PHPUnit, penolakan akses silang, dan interaksi maryUI/Livewire di desktop serta mobile terverifikasi. | Verifikasi atas `150838c` |
| M4.5 | Fortify menangani login dan logout sesi, CSRF, serta pembatasan lima percobaan per menit per email dan IP. Registrasi publik tertutup di UI dan backend. | `03950f4` |
| M4.6 | Audit fondasi diulang dan hasilnya dicatat di roadmap. | `6439df4` |
| M5.2 | Keputusan A01–A06, ERD, rancangan akses, rencana tes, dan skill proyek diselaraskan. | `58c6d96` |
| M5.3 | Review ERD dan sumber resmi wilayah. Status Wonorejo dan Sumber Rejeki perlu dipastikan sebelum seed. | Audit baca-saja |
| M5.4.1 | Migrasi memperluas `users` dan menambah sembilan tabel domain, termasuk `villages.is_active`. | `01aff23` |
| M5.4.2 | Seeder idempotent mencakup 8 kecamatan, 157 desa/kelurahan, 4 kategori, serta 6 fasilitas. Wonorejo sementara nonaktif. | `f04c19f` |
| M5.4.3 | Migrasi dan seeder pengembangan lulus. Koneksi Laravel mengonfirmasi 18 tabel, 13 FK, dan data master. | `e0fbf57` |
| M5.5.1 | Fortify menolak akun nonaktif. Gate membatasi akses admin/pemilik dan middleware mengakhiri sesi lama akun nonaktif pada permintaan berikutnya. | `4974043` |
| M5.5.2 | Model, relasi, dan Policies minimum tersedia. | `be6306f` |
| M5.5.3 | Perintah interaktif `admin:create` tersedia dengan aturan bersama minimum 6 karakter. | `96024ec`, `6b191a8` |
| M5.6 | Gerbang M4 diaudit ulang dengan regresi MariaDB, Playwright, dan pemeriksaan isolasi. | [Bukti audit](IMPLEMENTATION_PLAN.md#audit-final-fondasi-m56) |
| M5.7.2 | Beranda P01 berbasis referensi dengan enam kartu ilustrasi dan komposisi responsif. | `adb0c79` |
| P01 V1.1–V1.2 | Choices satu pilihan, toggle kategori, preferensi tema persisten, dan Neutral Dark dengan Brown Accent. | `18a9c35`, `99b9fe9` |
| M5.7.3 | P02 dengan lokasi bertingkat, filter fasilitas dan harga, pengurutan per periode, pagination sembilan penawaran, detail dasar, foto privat, dan pengalihan WhatsApp. | `48b6a12` |
| M5.7.4 | P03 detail properti responsif dengan breadcrumb/filter kembali, galeri hingga lima foto, modal, detail penawaran, pemilik, dan WhatsApp. | `8721a23` |
| M5.7.5 | P04 Tentang Kami berdasarkan referensi; kategori dan delapan kecamatan menuju filter katalog. | Implementasi lokal |
| M5.7.6 | P05 Panduan pencarian/pengajuan, ketentuan, FAQ satu kolom, dan CTA katalog. Kontak admin dari `ADMIN_WHATSAPP_NUMBER`; tanpa nomor valid, tombol menampilkan fallback. | Implementasi lokal |
| P05 V1.1 | Dua kartu jalur pengajuan informatif, empat langkah vertikal, lima ketentuan dengan judul dan ikon, serta tombol pil Mulai Cari Properti. CTA login dihapus dari Panduan, navbar publik, dan menu seluler. Rute Fortify `GET /login` dan `POST /login` tetap aktif. | Implementasi lokal |

### Lingkungan dan bukti verifikasi

- Workspace `D:/Projects/Properti_Balangan`, branch `main`. Stack terverifikasi memakai PHP 8.5.12, Laravel 13.45.0, Livewire 4.4.11, maryUI 2.9.11, Fortify 1.44.0, Tailwind CSS 4.3.5, daisyUI 5.8.3, Vite 8.4.1, dan MariaDB 10.11.16.
- MariaDB XAMPP di `127.0.0.1:3306`. Akun aplikasi hanya punya hak baca/tulis data di `properti_balangan`. Akun uji punya hak baca/tulis dan DDL yang diperlukan di `properti_balangan_test`. Akses silang ditolak. Kredensial lokal ada di `.env` dan `.env.testing` dengan ACL Windows, dan keduanya diabaikan Git. Contoh konfigurasi ada di [template aplikasi](../.env.example) dan [template uji](../.env.testing.example).
- M4.6 meluluskan validasi Composer, audit dependensi Composer/npm, build Vite, lint, Pint, lima tes PHPUnit (50 asersi), dan satu uji isolasi tambahan (5 asersi). Build menampilkan peringatan fallback font `fontaine` opsional.
- Pada M4.6, Playwright CLI 0.1.22 di Chrome desktop dan mobile memverifikasi login/logout, CSRF (419), rate limiting (429), registrasi (404), dan pembaruan Livewire (200). Console bersih, Alpine diinisialisasi sekali pada halaman smoke test, serta fixture dan sesi browser dibersihkan.
- Pada M5.4.1, PHPUnit lulus 8 tes dan 179 asersi, termasuk CHECK, UNIQUE, 13 FK dan indeks pendukung. Rollback dan penerapan ulang seluruh sepuluh migrasi terverifikasi hanya di `properti_balangan_test`. Lint PHP dan Pint lulus. [Bukti verifikasi skema](IMPLEMENTATION_PLAN.md#verifikasi-m541).
- Pada M5.4.2, tes seeder lulus 25 asersi di `properti_balangan_test`, mencakup jumlah, integritas relasi, dan dua eksekusi dengan hasil baris yang sama. Seeder bawaan hanya mengisi tabel referensi. [Verifikasi data master](IMPLEMENTATION_PLAN.md#seeder-data-master-m542).
- Pada M5.4.3, `properti_balangan_migration@127.0.0.1` menjalankan migrasi dan seed dengan hak terbatas pada database pengembangan. Akun migrasi terkunci setelah penerapan. Koneksi Laravel terverifikasi dengan akun aplikasi rutin. Tabel akun dan data bisnis kosong. [Verifikasi pengembangan](IMPLEMENTATION_PLAN.md#penerapan-database-pengembangan-m543).
- Pada M5.5.1, PHPUnit lulus 12 tes dan 268 asersi di `properti_balangan_test`, termasuk akses silang, pemeriksaan role ulang pada Livewire, dan invalidasi sesi serta token CSRF setelah akun dinonaktifkan. Playwright CLI memverifikasi login/logout admin di desktop, login pemilik di mobile, serta penolakan sesi lama dan login ulang setelah akun pemilik dinonaktifkan. Console bersih dan fixture uji dibersihkan. [Verifikasi autentikasi dan akses](IMPLEMENTATION_PLAN.md#fondasi-rbac-dan-akun-aktif-m551).
- Pada M5.7.3, build Vite, lint, Pint, dan PHPUnit lulus dengan 25 tes dan 598 asersi di `properti_balangan_test`. Playwright memverifikasi kedua tema di desktop 1536 px dan seluler 390 px, grid dua kolom di tablet 810 px, serta filter, pagination, foto, detail, dan perpindahan dari P01. Penawaran uji dibersihkan setelah pemeriksaan. [Baseline dan verifikasi P02](../DESIGN.md#p02--katalog-properti).
- Pada M5.7.4, seluruh PHPUnit lulus 25 tes/608 asersi, termasuk `PublicCatalogTest` 3 tes/100 asersi; build Vite dan Pint juga lulus. Playwright memeriksa P03 pada desktop 1536 px dan seluler 390 px dalam tema terang/Neutral Dark, lima thumbnail, pergantian foto, modal keyboard, breadcrumb dengan filter, tautan WhatsApp, dan tidak ada tombol Keluar. Fixture hanya menggunakan database uji. Tujuan akhir WhatsApp mengarah ke nomor pemilik yang disetujui; error console tersisa berasal dari manifest/handler eksternal WhatsApp di browser uji. [Baseline P03](../DESIGN.md#p03--detail-properti).
- Pada M5.7.5, Playwright memeriksa P04 pada desktop 1280 px dan seluler 390 px dalam tema terang/gelap. CSS Vite serta foto hero dan Tugu termuat; delapan kecamatan dan empat kategori mengarah ke query filter katalog. Menu seluler, CTA pencarian, dan P01–P03 lulus smoke check tanpa overflow.
- Pada M5.7.6, build Vite, kompilasi Blade, dan rute `/panduan` berhasil. Playwright memeriksa desktop 1280 px dan seluler 390 px pada kedua tema, aset lokal, FAQ satu kolom dengan jawaban tepat setelah pertanyaan, CTA katalog, fallback WhatsApp admin, menu seluler, serta P01–P04. Tidak ada overflow atau error console. `ADMIN_WHATSAPP_NUMBER` belum dikonfigurasi di lingkungan lokal, sehingga tombol admin tampil nonaktif; jalur akun pemilik tetap tersedia.
- Pada P05 V1.1, build Vite dan kompilasi Blade lulus. PHPUnit lulus 25 tes dan 608 asersi di `properti_balangan_test`. Playwright CLI memeriksa desktop 1280 px dan seluler 390 px dalam tema terang dan Neutral Dark tanpa overflow horizontal. FAQ, menu seluler, fokus dan navigasi CTA katalog lewat keyboard, serta formulir login melalui URL langsung terverifikasi. Tombol WhatsApp diuji dalam keadaan nonaktif dan dengan nomor uji yang membuka tab baru melalui intersepsi lokal. Sesi browser dan server uji ditutup. [Baseline P05](../DESIGN.md#p05--panduan)
- Seeder pengembangan menambah enam fasilitas sehingga delapan pilihan final tersedia. Empat entri historis dan relasinya tetap tersimpan. P02 memakai satu scope untuk katalog, detail, foto, dan WhatsApp yang memeriksa status terbit dan tersedia, soft delete, serta persetujuan publikasi dan kontak yang masih berlaku. [Rincian P02](IMPLEMENTATION_PLAN.md#p02-katalog-publik-m573) · [Aturan bisnis](BUSINESS_RULES.md).

### Lanjutan yang masih terbuka

- P06 M5.7.7B tersedia di `/wilayah` dengan filter, daftar, ringkasan, drawer seluler, dan peta jalan OSM. Titik tetap memerlukan izin yang berlaku. Mode satelit masuk tahap C. [Sumber dan selisih kode wilayah](GEO_P06.md)

- Untuk mengulang verifikasi, jalankan `npm.cmd run build` dan `php vendor/phpunit/phpunit/phpunit --colors=never` dari root dengan MariaDB XAMPP aktif. Gunakan `properti_balangan_test` untuk percobaan dengan penawaran uji.
- Rute privat memakai `auth:web` dan Gate role yang sesuai. Pekerjaan yang masih terbuka mencakup pengelolaan akun oleh admin, pencabutan serentak sesi saat penonaktifan, serta pengajuan, review, dan pembaruan penawaran. Saat membuat form privat, gunakan desa/kelurahan aktif sebagai pilihan baru dan pertahankan referensi historis Wonorejo. [Roadmap](IMPLEMENTATION_PLAN.md).
- P01, P02, dan P03 memiliki baseline visual. Alur pengajuan, review, pembaruan penawaran, dan pengelolaan akun tetap terbuka sesuai roadmap. Catat Black Box penelitian dari eksekusi aktual setelah alur terkait tersedia. [Baseline visual](../DESIGN.md) · [Rencana tes](TEST_PLAN.md).
- P04 Tentang Kami tersedia pada `/tentang-kami`; halaman memakai aset lokal Tugu Paringin dan tautan filter kategori/wilayah. [Baseline P04](../DESIGN.md#p04--tentang-kami).
- P05 Panduan tersedia pada `/panduan`. Kontak admin memakai `ADMIN_WHATSAPP_NUMBER` di `.env` dalam format digit internasional tanpa tanda `+`. Jika nomor kosong atau tidak valid, tombol nonaktif dan menampilkan keterangan bahwa kontak belum tersedia. Admin dan pemilik dapat membuka `/login` secara langsung. [Baseline P05](../DESIGN.md#p05--panduan)

## Konteks penelitian
Judul: Rancang Bangun Sistem Informasi Promosi dan Pencarian Properti Sewaan Berbasis Web di Kabupaten Balangan. Skripsi S1 SI, satu pengembang. Objek rumah, kos, tanah dan ruko di Balangan. Studi pendahuluan tujuh pemilik dan observasi: promosi Facebook, WhatsApp dan kenalan; informasi harga/lokasi/fasilitas/ketersediaan kadang tidak lengkap atau mutakhir; calon penyewa sering bertanya ulang; beberapa pemilik membutuhkan bantuan promosi. Jangan generalisasi ke seluruh pemilik Balangan.

As-Is: promosi melalui kanal tersebut, calon penyewa menghubungi penawar, pembaruan iklan tidak selalu konsisten. Belum ada website/admin publikasi dalam As-Is. To-Be: empat proses di PRD. Pemeriksaan admin adalah kelengkapan/kesesuaian informasi, bukan legalitas/inspeksi fisik.

Dosen mengarahkan ke BAB III, belum menyetujui Waterfall secara eksplisit. Konfirmasi kebutuhan di awal dan Black Box Testing terdokumentasi setelah implementasi. Jangan mengarang hasil penelitian atau pengujian.

## Keputusan dan batasan
Lihat BUSINESS_RULES.md. Admin membuat akun pemilik; pemilik boleh tanpa akun; calon penyewa tidak punya akun. Kontak langsung WhatsApp pemilik. Tidak ada role perantara, booking, pembayaran, kontrak, chat, AI, aplikasi native, peta kompleks atau verifikasi legal otomatis. Informasi ketentuan pembayaran sewa hanya teks jika relevan, bukan transaksi.

Keputusan setelah audit M3.1 mencakup Laravel 13 tanpa starter kit, Livewire 4, maryUI, Fortify tanpa registrasi publik dan MariaDB. Codex menggunakan gambar referensi serta DESIGN.md untuk UI. Semua perubahan penawaran yang diajukan pemilik wajib review admin. Aturan terkini tercatat di [A01–A06](BUSINESS_RULES.md).

## Audit awal Windows (hasil terminal pengguna)
| Komponen | Hasil |
|---|---|
| PHP | 8.5.12, C:/xampp/php/php.exe; php.ini di folder sama |
| Composer | 2.9.7, PHP sama |
| Laravel Installer | 5.32.0 |
| Node/npm | 24.22.1 / 11.19.1 |
| MariaDB | 10.11.16; SELECT VERSION() via root berhasil setelah server hidup |
| Git/Codex | 2.54.0.windows.1 / 0.174.0 |
| PHP extensions | pdo_mysql, mbstring, curl, openssl, fileinfo, gd, zip, dan ekstensi inti tersedia |
| RAM | 7.24 GiB terlihat OS, 1.35 GiB bebas pada audit |
| Storage | C: 37.54 GB bebas; D: 86.69 GB; G: 35.67 GB |
| SQL Server | SQLEXPRESS berjalan, working set 13.87 MiB saat sampel; jangan ubah |
| Playwright CLI | 0.1.22; Chrome open/snapshot/eval title/close berhasil |

Audit M3.1 mencatat bahwa klien MariaDB ada di `C:/xampp/mysql/bin/mysql.exe` di luar PATH. Saat itu MariaDB belum aktif dan workspace masih berupa paket dokumen. Status koneksi, dependensi, dan aplikasi terbaru tercatat pada bagian status di atas.
