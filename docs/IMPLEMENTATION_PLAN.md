# Roadmap dan gerbang implementasi
| Fase | Tugas | Gerbang |
|---|---|---|
| M0 | Audit Windows, DB, CLI | Selesai audit dasar berdasarkan terminal; bukan tes aplikasi |
| M1 | Pilih UI library dan database | maryUI dan MariaDB disetujui |
| M2 | PRD, business rules, ERD | Aturan utama selesai; konfirmasi A01–A06 dan baseline sebelum migrations |
| M3 | Siapkan repo dan dokumentasi | Audit M3.1 mengonfirmasi paket dokumen dan skill di workspace. M3.3 menyiapkan Git dan commit baseline dokumentasi serta skill. Bootstrap aplikasi masuk M4. |
| M4 | Bootstrap Laravel tanpa starter kit, Livewire 4, maryUI, Fortify, MariaDB | Instalasi dengan izin, koneksi DB proyek dan DB uji, build/test dasar, login/logout dan role, registrasi publik tertutup di backend dan UI, browser lulus. |
| M5 | UI/UX | Gambar referensi dan baseline per halaman dicatat di DESIGN.md serta disetujui sebelum implementasi. |
| M6a | Fondasi data | Migrasi, seed, Policies, pemilik dengan/tanpa akun, master data; tes akses |
| M6b | Pengajuan pemilik | Draf, submit, foto/fasilitas, validasi; browser dan Feature tests |
| M6c | Review admin | Antrean, approve/revisi, admin direct dengan izin; tes transisi |
| M6d | Katalog publik | Filter, pagination, detail, WA, akses media scope; tes kebocoran |
| M6e | Pembaruan | Semua perubahan penawaran yang diajukan pemilik wajib review admin, termasuk status dua arah. Sembunyikan saat pending/revisi dan uji regresi. Admin dapat mengelola langsung setelah cek dan izin. |
| M7 | Pengujian/dokumentasi/deployment jika disetujui | Black Box aktual, perbaikan dan re-test; hosting belum dipilih |

M4 hanya layout dasar; desain halaman bisnis M5 sebelum implementasi masing-masing halaman. M6 per tugas kecil, bukan semua modul sekali jalan. Gunakan Git commit setelah verifikasi jika diizinkan, jangan hapus perubahan pengguna. Tidak ada penginstalan otomatis dari paket dokumen.
