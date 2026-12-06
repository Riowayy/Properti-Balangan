# Audit situs publik M5.7.8

Tanggal: 6 Desember 2026. Status quality gate lokal: **PASS**. Cakupan: P01 sampai P06, rute publik terkait, dan fixture demo. Hasil ini untuk regresi teknis lokal.

## Temuan dan tindakan

| Area | Bukti dan perbaikan |
|---|---|
| P01, data dan navigasi | Reproduksi browser baseline membuka modal untuk `Rumah Minimalis Modern` dan tetap di `/`. P01 kini mengambil maksimal enam penawaran dari `visibleToPublic()` dengan urutan `published_at`, lalu ID menurun. Kartu memakai foto dari rute publik dan menuju P03. Filter kartu tetap bekerja pada enam penawaran terbaru. Form meneruskan kueri ke katalog. |
| Demo dan consent | Scope lama menyaring titik demo di model koordinat, tetapi rute penawaran masih memakai scope yang tidak menyaring listing demo. Scope sekarang mengecualikan flag demo dan prefiks fixture di luar lokal, termasuk setelah perubahan koordinat mereset flag. Regresi mencakup daftar, detail, foto, kontak, dan preview berizin lokal. |
| Seed dan cleanup | Reproduksi di DB uji memunculkan `MassAssignmentException` untuk foto fixture. Seed kini mengisi atribut dari data fixture yang dipercaya. Seed/cleanup memerlukan env lokal dan DB loopback. Cleanup mencocokkan judul, identitas pemilik tanpa akun, nomor dummy, flag, dan path yang diharapkan. File dihapus setelah transaksi dan jika tidak dipakai foto lain. Uji seed dua kali menghasilkan 12 fixture tanpa duplikasi lalu cleanup menyisakan penawaran asli berprefiks. DB lokal tidak di-seed atau di-cleanup selama audit. |
| WhatsApp dan konfigurasi | Nomor admin sebelumnya tertanam sebagai default. P05 kini hanya membaca env lokal dan memvalidasi digit internasional. Env lokal mempertahankan nomor aktif. CTA disembunyikan saat nilai kosong/salah. Regresi PHPUnit memeriksa URL dari konfigurasi uji. Owner memakai ID penawaran berscope dan nomor dengan persetujuan berlaku. |
| Peta dan kondisi balapan | Telaah kode menemukan pemuatan batas desa baru dicache setelah `await`. Permintaan yang tumpang tindih dapat mengambil file yang sama dan kegagalan lama dapat menampilkan status untuk pilihan baru. Cache menyimpan promise, mengizinkan percobaan ulang jika gagal, dan mengabaikan hasil lama. Playwright menunda satu respons, mengganti pilihan dua kali, dan mereset filter. Hasilnya satu permintaan, tanpa outline lama, dan pemilihan ulang memanfaatkan data yang telah dimuat. |
| Komponen, CSS, JS, dan aset | Kategori dan ikon yang sama dipakai lintas P01/P02/P06/footer melalui satu daftar. Validasi antar halaman tetap pada alur masing-masing karena kontrak URL dan Livewire berbeda. Modal ilustrasi dan CSS/JS terkait dihapus bersama jalur yang diganti. Template `welcome` bawaan tidak ditemukan pada rute atau pemanggil aktif. Aset demo, PNG sumber dan baseline desain dipertahankan. Plus Jakarta Sans dipakai layout publik. Instrument Sans masih tercantum pada token global, sehingga audit ini tidak menghapusnya. |
| Keamanan | Scope publik diperiksa dari query sampai URL detail/foto/kontak, termasuk 404 untuk foto lintas listing dan pencabutan consent. Blade memakai escaping, data marker memakai enkode JSON dengan karakter HTML yang di-escape, dan popup memakai `textContent`. Form autentikasi memakai CSRF dan middleware web. Filter Livewire memvalidasi kembali input, sementara hasil terapan dikunci. Regresi autentikasi, akun nonaktif, Policies dan scope ikut suite penuh. `.env` diabaikan Git. Key browser MapTiler berasal dari konfigurasi dan tampil sesuai kontrak vendor pada request tile. |
| Query dan payload | Pengukuran lokal melalui HTTP kernel dengan fixture tersedia menghasilkan query dan HTML mentah P01 5/129.693 byte, P02 9/95.796, P03 7/34.418, P04 0/33.347, P05 0/42.897, P06 8/118.738. Eager loading P01 mencakup kategori, desa/kecamatan dan foto utama. P02/P03/P06 juga memuat relasi yang dipakai kartu/marker. Ini sampel lokal, tanpa hasil benchmark produksi. |

## Quality gate

| Cek | Status | Bukti |
|---|---|---|
| Baseline PHPUnit | PASS | 31 tes, 719 asersi sebelum perubahan. DB `properti_balangan_test`. |
| Seluruh PHPUnit final | PASS | 33 tes, 751 asersi setelah perubahan. Termasuk scope, demo lifecycle, kontak terkonfigurasi, consent, filter, galeri 1/5 foto, akses akun dan policy. |
| Pint, lint JS, Blade, build | PASS | `vendor/bin/pint --test`, `node --check` pada kedua entri JS, kompilasi view dan `npm run build`. Build memberi peringatan paket opsional Fontaine; font situs tetap termuat. |
| Audit dependency | PASS | `composer audit --no-interaction` tidak menemukan advisori. `npm audit` dan `npm audit --omit=dev` melaporkan nol kerentanan. |
| Browser P01 sampai P06 | PASS | Playwright CLI, port 8000 dengan aset build, 1440 dan 390 px, kedua tema, tanpa overflow atau exception halaman. Empty/reset P01, pencarian kosong dan urutan harga P02, galeri/URL kontak P03, tautan kategori P04, FAQ/CTA admin P05, filter, popup, geolocation dan zoom fullscreen P06. Kontak admin diintersepsi dan kontak pemilik diperiksa sebagai redirect. |
| Satelit nyata dan fallback | PASS | Tile MapTiler HTTP 200 pada P03 dan P06. Simulasi HTTP 429 pada P03 dan P06 kembali ke OSM. |

## Risiko dan batas pemeriksaan

P06 masih memuat semua hasil publik yang cocok. Ukur ukuran respons dan waktu render setelah volume data representatif tersedia sebelum menambah pembatasan daftar. Paket Free MapTiler tetap bergantung pada kuota dan konfigurasi allowed origin di dashboard penyedia. File fixture memakai operasi storage di luar jaminan transaksi SQL dan penghapusan file dapat gagal setelah transaksi. Tidak ada audit produksi atau pengukuran beban dalam fase ini.
