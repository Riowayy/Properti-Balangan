# Handoff v1.0 — 5 Desember 2026

## Konteks penelitian
Judul: Rancang Bangun Sistem Informasi Promosi dan Pencarian Properti Sewaan Berbasis Web di Kabupaten Balangan. Skripsi S1 SI, satu pengembang. Objek rumah, kos, tanah dan ruko di Balangan. Studi pendahuluan tujuh pemilik dan observasi: promosi Facebook, WhatsApp dan kenalan; informasi harga/lokasi/fasilitas/ketersediaan kadang tidak lengkap atau mutakhir; calon penyewa sering bertanya ulang; beberapa pemilik membutuhkan bantuan promosi. Jangan generalisasi ke seluruh pemilik Balangan.

As-Is: promosi melalui kanal tersebut, calon penyewa menghubungi penawar, pembaruan iklan tidak selalu konsisten. Belum ada website/admin publikasi dalam As-Is. To-Be: empat proses di PRD. Pemeriksaan admin adalah kelengkapan/kesesuaian informasi, bukan legalitas/inspeksi fisik.

Dosen mengarahkan ke BAB III, belum menyetujui Waterfall secara eksplisit. Konfirmasi kebutuhan di awal dan Black Box Testing terdokumentasi setelah implementasi. Jangan mengarang hasil penelitian atau pengujian.

## Keputusan dan batasan
Lihat BUSINESS_RULES.md. Admin membuat akun pemilik; pemilik boleh tanpa akun; calon penyewa tidak punya akun. Kontak langsung WhatsApp pemilik. Tidak ada role perantara, booking, pembayaran, kontrak, chat, AI, aplikasi native, peta kompleks atau verifikasi legal otomatis. Informasi ketentuan pembayaran sewa hanya teks jika relevan, bukan transaksi.

Keputusan setelah audit M3.1: Laravel 13 tanpa starter kit, Livewire 4, maryUI, Fortify tanpa registrasi publik dan MariaDB. Codex menggunakan gambar referensi serta DESIGN.md untuk UI. Semua perubahan penawaran yang diajukan pemilik wajib review admin. A01–A06 tetap asumsi sebelum konfirmasi.

## Audit Windows (hasil terminal pengguna)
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

MariaDB executable C:/xampp/mysql/bin/mysql.exe tidak ada di PATH. Hasil `SELECT VERSION()` di tabel adalah hasil audit awal. Audit M3.1 mendapati klien 10.11.16 dan `pdo_mysql` tersedia, tetapi MariaDB tidak berjalan dan koneksi `127.0.0.1:3306` ditolak. Koneksi dengan akun khusus, DB proyek, dan DB uji belum terverifikasi.

Dokumen dan kedua skill proyek sudah ada di D:/Projects/Properti_Balangan. Audit M3.1 belum menemukan Git, scaffold Laravel, manifest atau lockfile, dan mengonfirmasi versi Playwright CLI 0.1.22. Verifikasi dependensi, build, dan browser aplikasi menunggu bootstrap M4 dengan izin.
