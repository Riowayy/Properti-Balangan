# Audit akhir admin M5.8.7

Baseline `938c3ad`. Cakupan A01–A06 dan integrasi P01–P06 berdasarkan [DESIGN.md](../DESIGN.md), [aturan bisnis](BUSINESS_RULES.md), dan [handoff](HANDOFF.md). Pemeriksaan ini memakai MariaDB uji terisolasi.

## Temuan dan tindakan

| Area | Hasil audit |
|---|---|
| UI dan navigasi | A01–A06 memakai layout dan sidebar admin bersama, termasuk penanda rute aktif, drawer dan tema. A02/A03 berbagi pola tabel, filter, pagination, dan keadaan kosong. A04 memakai editor yang sama untuk tambah dan edit. A05 memakai komponen status dan thumbnail admin. P01–P06 berbagi header, footer, navigasi, dan tema publik. |
| Akses dan validasi | Rute admin memakai autentikasi dan Gate. Komponen privat mengotorisasi target serta mutasi pada server. Middleware akun aktif berlaku juga pada update Livewire. Form admin memakai validasi server, atribut model yang dibatasi, dan proteksi CSRF middleware web. |
| Consent dan publikasi | P01, P02, P03, P06, foto, dan kontak memakai scope visibilitas bersama. Scope memeriksa status, penghapusan, waktu dan pencabutan consent, serta kecocokan nomor WhatsApp. A03 memeriksa versi dan status sebelum memutuskan pengajuan. A04 mencatat publikasi langsung sebagai keputusan admin. A05 mencabut persetujuan nomor lama saat kontak berubah. |
| Master data | Filter publik dan pilihan baru memakai entri aktif. Relasi historis tetap tersedia pada detail dan editor terkait. Validasi P02 mengembalikan HTTP 422 untuk kategori atau fasilitas nonaktif. Pilihan P06 divalidasi di server melalui data aktif. |
| Dependensi | Baseline Composer memiliki 56 advisory pada 12 paket. Pembaruan terarah mengubah 13 versi paket yang sudah ada, termasuk Laravel 13.48.0 dan Fortify 1.45.0. Audit lockfile setelah pembaruan melaporkan nol advisory Composer dan npm. CLI Composer juga menampilkan peringatan versi lokal saat pemindaian awal. |
| Login | Limiter aplikasi memakai kunci dari Fortify 1.45, yang mengaitkan percobaan login dengan identitas akun yang ditemukan. Batas login tetap lima percobaan per menit. [Advisory Fortify](https://github.com/laravel/fortify/security/advisories/GHSA-j2hx-42rj-gx4f) |
| Fontaine | Opsi `optimizedFallbacks` dinonaktifkan eksplisit pada kedua keluarga font. Build awal sudah melewati fallback berbasis metrik karena Fontaine tidak terpasang. Build akhir menghasilkan berkas CSS font dengan hash yang sama dan tanpa peringatan tersebut. |

## Query dan lifecycle

Profil memakai HTTP kernel, admin fixture yang sama, dan delapan penawaran (empat terbit, empat pending). Pengukuran kedua memakai dua penawaran (satu per status) melalui transaksi yang dibatalkan. Semua respons berstatus 200.

| Rute | Query, 2 dan 8 penawaran |
|---|---:|
| A01 dashboard | 8 |
| A02 daftar | 10 |
| A03 antrean dan detail | 9 masing-masing |
| A04 tambah | 4 |
| A05 daftar dan detail | 6 dan 9 |
| A06 kategori | 4 |
| P01–P06 berurutan | 7, 12, 8, 2, 1, 9 |

Jumlah query tetap pada kedua ukuran sampel. Daftar memuat relasi yang ditampilkan dengan eager loading atau `withCount`. P01, P02, P04, dan P06 masing-masing membaca kategori aktif dua kali untuk konten dan footer. Biayanya satu query tambahan per respons dan tidak bertambah mengikuti jumlah penawaran. Pembacaan langsung dari database mempertahankan regresi A06 untuk status yang baru berubah. Statistik A01/A02 dan pilihan A06 juga membaca kondisi terkini.

Grafik A01 melepas instance dan observer saat komponen ditinggalkan. Peta membersihkan instance pada `livewire:navigating` dan memasang ulang pada `livewire:navigated`. A04 memuat peta pada tab Lokasi. Rute admin dan hasil publik dinamis memakai `private, no-store`. Pemeriksaan browser mengukur perpindahan A01 ke A02 melalui tautan sidebar asli.

## Smoke test browser

Playwright CLI memakai `127.0.0.2:8000` agar server pengembangan di `127.0.0.1:8000` tetap tersedia. Semua 14 rute sampel (A01–A06, detail A03 dan A05, P01–P06) merespons 200 pada 1440 dan 390 px dalam tema terang serta Neutral Dark. Tamu dialihkan ke login dan akun pemilik mendapat 403 pada A06. P03 tetap menampilkan fasilitas historis nonaktif. Filter P02 untuk kategori dan fasilitas nonaktif masing-masing mengembalikan 422. Smoke test tidak mencatat exception JavaScript halaman.

Pemeriksaan ukuran dokumen pada A04, A06, P03, dan P06 tidak menemukan overflow horizontal pada empat kombinasi. Perpindahan A01 → A02 memakai satu fetch di setiap kombinasi. Sampel klik hingga judul A02 siap masing-masing 591 dan 774 ms pada 1440 px, serta 822 dan 647 ms pada 390 px, dengan urutan terang lalu gelap. Satu sampel per kombinasi mengonfirmasi jumlah request tanpa menetapkan perubahan latensi terhadap baseline.

## Quality gate akhir

- PHPUnit penuh pada MariaDB uji lulus 55 tes dengan 1.266 asersi. Putaran akhir memakai direktori kompilasi Blade terisolasi dan dijalankan setelah pembaruan Composer serta cleanup fixture browser.
- Pint, lint PHP dan JavaScript, kompilasi Blade, build Vite, validasi Composer, dan `git diff --check` lulus. Composer dan npm melaporkan nol advisory pada lockfile akhir.
- Fixture browser dan sesi dibersihkan. Database pengembangan tidak dipakai untuk menulis data audit.

## Batas dan tindak lanjut

- SMTP nyata menunggu integrasi akhir. Cakupan regresi A05 memakai mail fake serta simulasi kegagalan transport.
- Pengukuran lokal memakai fixture kecil dan tile eksternal yang diintersepsi. Kapasitas produksi dan kuota penyedia tile berada di luar pengukuran ini.
