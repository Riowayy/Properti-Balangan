# Roadmap dan gerbang implementasi
| Fase | Tugas | Gerbang |
|---|---|---|
| M0 | Audit Windows, DB, CLI | Selesai audit dasar berdasarkan terminal; bukan tes aplikasi |
| M1 | Pilih UI library dan database | maryUI dan MariaDB disetujui |
| M2 | PRD, business rules, ERD | Aturan utama selesai; konfirmasi A01–A06 dan baseline sebelum migrations |
| M3 | Siapkan repo dan dokumentasi | Audit M3.1 mengonfirmasi paket dokumen dan skill di workspace. M3.3 menyiapkan Git dan commit baseline dokumentasi serta skill. Bootstrap aplikasi masuk M4. |
| M4 | Bootstrap Laravel tanpa starter kit, Livewire 4, maryUI, Fortify, MariaDB | Fondasi teknis lulus [audit M4.6](#audit-m46), termasuk koneksi DB, build, login/logout, penutupan registrasi, dan browser. Gerbang M4 masih terbuka untuk role admin/pemilik. |
| M5 | UI/UX | Gambar referensi dan baseline per halaman dicatat di DESIGN.md serta disetujui sebelum implementasi. |
| M6a | Fondasi data | Migrasi, seed, Policies, pemilik dengan/tanpa akun, master data; tes akses |
| M6b | Pengajuan pemilik | Draf, submit, foto/fasilitas, validasi; browser dan Feature tests |
| M6c | Review admin | Antrean, approve/revisi, admin direct dengan izin; tes transisi |
| M6d | Katalog publik | Filter, pagination, detail, WA, akses media scope; tes kebocoran |
| M6e | Pembaruan | Semua perubahan penawaran yang diajukan pemilik wajib review admin, termasuk status dua arah. Sembunyikan saat pending/revisi dan uji regresi. Admin dapat mengelola langsung setelah cek dan izin. |
| M7 | Pengujian/dokumentasi/deployment jika disetujui | Black Box aktual, perbaikan dan re-test; hosting belum dipilih |

M4 hanya layout dasar; desain halaman bisnis M5 sebelum implementasi masing-masing halaman. M6 per tugas kecil, bukan semua modul sekali jalan. Gunakan Git commit setelah verifikasi jika diizinkan, jangan hapus perubahan pengguna. Tidak ada penginstalan otomatis dari paket dokumen.

## Audit M4.6

Audit lokal 5 Desember 2026 pada baseline aplikasi `03950f4`, mengacu pada [AGENTS.md](../AGENTS.md), [PRD](PRD_MVP.md), [TRD](TRD.md), dan [TEST_PLAN](TEST_PLAN.md).

| Komponen | Versi aktual |
|---|---|
| PHP, Composer, Laravel | 8.5.12, 2.9.7, 13.45.0 |
| Livewire, maryUI, Fortify | 4.4.11, 2.9.11, 1.44.0 |
| Node.js, npm, Vite, laravel-vite-plugin | 24.22.1, 11.19.1, 8.4.1, 3.2.1 |
| Tailwind CSS, daisyUI | 4.3.5, 5.8.3 |
| MariaDB XAMPP, PHPUnit, Playwright CLI | 10.11.16, 12.5.47, 0.1.22 |

| Pemeriksaan | Hasil aktual |
|---|---|
| Dependensi dan build | Versi terpasang cocok dengan lockfile. Composer lulus validasi manifest dan syarat platform. Audit Composer dan npm tidak melaporkan temuan. Build Vite standar lulus dengan peringatan fallback font `fontaine` opsional. Flux dan paket Alpine terpisah tidak terpasang. |
| Laravel dan MariaDB | Kedua koneksi menggunakan `mariadb`, `utf8mb4`, dan `utf8mb4_unicode_ci`. Hak akses akun dibatasi ke database masing-masing dan kedua percobaan lintas database ditolak (1044). ACL Windows dan pengecualian Git terverifikasi untuk file kredensial. |
| PHPUnit dan pemeriksaan kode | 5 tes lulus dengan 50 asersi, termasuk rotasi sesi, logout, kredensial salah, rate limiting, dan registrasi tertutup. Uji isolasi tambahan lulus dengan 5 asersi meski proses mewarisi konfigurasi aplikasi. Lint PHP dan Pint pada sumber terlacak lulus. |
| Playwright CLI | Chrome desktop 1366 × 768 dan mobile 390 × 844 lulus untuk login, logout, CSRF tanpa token (419), rate limiting (429), dan GET/POST registrasi (404). Tombol maryUI memicu update Livewire (200) pada kedua viewport. Alpine diinisialisasi sekali per halaman smoke test dan console tanpa error. Sesi browser ditutup dan fixture sementara dibersihkan. |

Migrasi hanya dijalankan oleh PHPUnit pada database uji terisolasi. Database pengembangan tetap kosong. Login umum dan penutupan registrasi memverifikasi sebagian BB01–BB02. Pembatasan role admin/pemilik, akun nonaktif, dan Policies belum tersedia. Kasus terkait role dan alur bisnis tetap belum diuji, dan A01–A06 tetap menunggu konfirmasi sebelum migrasi bisnis.
