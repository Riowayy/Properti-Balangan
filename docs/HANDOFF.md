# Handoff Properti Sewaan Balangan

## Status per 5 Desember 2026

Fondasi teknis M4 lulus audit. Gerbang M4 masih terbuka untuk role admin/pemilik dan Policies. Login Fortify dengan form maryUI sementara sudah teruji di MariaDB pengujian. Database pengembangan masih kosong, sehingga login dengan akun pengembangan menunggu migrasi dan penyediaan akun yang diizinkan. Versi aktual dan hasil terperinci tercatat di [audit M4.6](IMPLEMENTATION_PLAN.md#audit-m46). Keputusan A01–A06 telah diselaraskan pada [M5.2](IMPLEMENTATION_PLAN.md#finalisasi-m52).

### Pekerjaan hari ini

| Tahap | Hasil | Commit |
|---|---|---|
| M3.1–M3.3 | Audit lingkungan dan dokumentasi. Sinkronisasi keputusan stack, alur desain memakai gambar referensi dan DESIGN.md, serta kewajiban review untuk semua perubahan penawaran pemilik. Git diinisialisasi dan baseline dokumen serta skill proyek dicatat. | `ed8fff0` |
| M4.1 | Scaffold Laravel 13 tanpa starter kit diintegrasikan setelah menjaga baseline proyek. | `51c6c03` |
| M4.2 | Livewire 4, maryUI 2, Tailwind CSS 4 dan daisyUI 5 terintegrasi dengan Vite bawaan. Alpine dimuat dari Livewire. | `20edb8f` |
| M4.3 | MariaDB `utf8mb4` disiapkan untuk database pengembangan dan pengujian dengan akun serta hak akses terpisah. | `150838c` |
| M4.4 | Build, regresi PHPUnit, penolakan akses silang, dan interaksi maryUI/Livewire di desktop serta mobile terverifikasi. | Verifikasi atas `150838c` |
| M4.5 | Fortify menangani login dan logout sesi, CSRF, serta pembatasan lima percobaan per menit per email dan IP. Registrasi publik tertutup di UI dan backend. | `03950f4` |
| M4.6 | Audit fondasi diulang dan hasilnya dicatat di roadmap. | `6439df4` |
| M5.2 | Keputusan A01–A06, ERD, rancangan akses, rencana tes, dan skill proyek diselaraskan. | [Finalisasi dokumentasi](IMPLEMENTATION_PLAN.md#finalisasi-m52) |
| M5.4.1 | Sepuluh migrasi domain lulus uji skema, rollback, dan penerapan ulang di MariaDB pengujian. Database pengembangan masih kosong dan data wilayah menunggu seed yang disetujui. | [Verifikasi M5.4.1](IMPLEMENTATION_PLAN.md#verifikasi-m541) |

### Lingkungan dan bukti verifikasi

- Workspace `D:/Projects/Properti_Balangan`, branch `master`. Stack terverifikasi memakai PHP 8.5.12, Laravel 13.45.0, Livewire 4.4.11, maryUI 2.9.11, Fortify 1.44.0, Tailwind CSS 4.3.5, daisyUI 5.8.3, Vite 8.4.1, dan MariaDB 10.11.16.
- MariaDB XAMPP di `127.0.0.1:3306`. Akun aplikasi hanya punya hak baca/tulis data di `properti_balangan`. Akun uji punya hak baca/tulis dan DDL yang diperlukan di `properti_balangan_test`. Akses silang ditolak. Kredensial lokal ada di `.env` dan `.env.testing` dengan ACL Windows, dan keduanya diabaikan Git. Contoh konfigurasi ada di [template aplikasi](../.env.example) dan [template uji](../.env.testing.example).
- Audit terakhir meluluskan validasi Composer, audit dependensi Composer/npm, build Vite, lint, Pint, lima tes PHPUnit (50 asersi), dan satu uji isolasi tambahan (5 asersi). Build menampilkan peringatan fallback font `fontaine` opsional.
- Playwright CLI 0.1.22 di Chrome desktop dan mobile memverifikasi login/logout, CSRF (419), rate limiting (429), registrasi (404), dan pembaruan Livewire (200). Console bersih, Alpine diinisialisasi sekali pada halaman smoke test, dan fixture serta sesi browser telah dibersihkan. Migrasi hanya dijalankan oleh PHPUnit di database uji. Akun dummy sudah dihapus.

### Lanjutan yang masih terbuka

- Untuk mengulang verifikasi, jalankan `npm.cmd run build` dan `php vendor/phpunit/phpunit/phpunit --colors=never` dari root dengan MariaDB XAMPP aktif. PHPUnit memakai database uji lokal dan pengujian autentikasi menyegarkan skema uji. Simpan hanya data dummy di database uji.
- Role admin/pemilik, akun nonaktif, pembuatan akun pemilik oleh admin, Policies, dan modul bisnis belum diimplementasikan. BB01–BB02 baru terverifikasi sebagian melalui autentikasi umum dan penutupan registrasi. Kasus Black Box penelitian lengkap menunggu fitur dan pembatasan akses terkait.
- A01–A06 sudah ditetapkan pada M5.2. Validasi sumber resmi wilayah Balangan sebelum seed. Baseline visual halaman bisnis menunggu gambar referensi dan persetujuan di [DESIGN.md](../DESIGN.md). Lanjutkan sesuai gerbang dan izin di [IMPLEMENTATION_PLAN.md](IMPLEMENTATION_PLAN.md).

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
