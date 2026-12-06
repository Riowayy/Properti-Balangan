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

## M5.7.9 - Cleanup dan profiling final

Status quality gate lokal **PASS** untuk keadaan setelah cleanup, 6 Desember 2026. `php artisan demo:cleanup` dijalankan pada database lokal setelah pembacaan fingerprint data dan schema. Terhapus 12 listing, 3 pemilik, 12 foto, 12 review dan relasi fasilitas dummy. File storage `temporary-demo` tersisa 0. User/admin 1, kecamatan 8, desa 157, kategori 4 dan fasilitas 12 mempertahankan fingerprint. Hash schema cocok. Seluruh listing lokal sebelum cleanup adalah fixture, sehingga tidak ada penawaran asli yang tersisa untuk diprofilkan. Fixture PHPUnit tetap tersedia di source.

### Bottleneck dan tindakan

Network pada kunjungan pertama menemukan WOFF2 dipreload sementara browser mengambil WOFF dari CSS font plugin. Menambahkan `preload: false` pada Plus Jakarta Sans menghilangkan lima transfer redundan. Pada sampel pertama, jumlah request font turun 9 menjadi 4 dan byte transfer font turun 126.888 menjadi 64.932 (48,8%). Family, bobot dan font-display tetap. Manifest font dev ikut diperbarui oleh build.

Median berikut berasal dari tiga putaran navigasi pada masing-masing lebar 1440 dan 390 px, dengan cache browser biasa dan aset build. Angka dalam ms, memakai Navigation Timing. Kolom DOM adalah DOMContentLoaded sejak awal navigasi.

| Halaman | TTFB sebelum | TTFB sesudah | DOM sebelum | DOM sesudah | Load sebelum | Load sesudah |
|---|---|---|---|---|---|---|
| P01 | 109,2 | 116,8 | 231,8 | 251,6 | 246,6 | 258,7 |
| P02 | 105,5 | 109,8 | 168,2 | 193,8 | 201,8 | 216,2 |
| P04 | 71,3 | 82,3 | 125,1 | 145,4 | 176,2 | 179,5 |
| P05 | 73,7 | 85,7 | 140,8 | 155,0 | 181,5 | 187,3 |
| P06 | 99,2 | 109,7 | 221,0 | 237,9 | 224,2 | 252,5 |

Latency sesudah lebih tinggi pada sampel ini. Perubahan terbukti mengurangi permintaan dan transfer font, sementara percepatan navigasi belum terbukti. Pengukuran dilakukan pada development server lokal tanpa throttling dan tanpa isolasi beban mesin.

Profil query HTTP kernel setelah cleanup menghasilkan P01 1 query/105.969 byte HTML, P02 3/49.879, P04 0/33.347, P05 0/42.897, dan P06 4/90.892. P03 bekas demo menghasilkan 404. Dibanding audit sebelumnya, perbedaan jumlah query dan HTML terutama berasal dari penghapusan data dummy. Angka tersebut tidak dipakai sebagai bukti optimasi query. Tidak ditemukan alasan terukur untuk mengubah query kosong, menyimpan master data dalam cache, atau mengubah render menjadi navigasi SPA.

JS/CSS ditelusuri melalui Resource Timing. Sampel sesudah memuat dua file GeoJSON awal sebesar 12.745 dan 125.664 byte termasuk overhead transfer pada 3,7 dan 6,9 ms. GeoJSON desa tetap dimuat saat dipilih. Tile eksternal dimuat asinkron. Sampel akhir mempunyai 9 tile OSM termuat. Pada delapan scroll bolak-balik P06 setelah peta siap, PerformanceObserver tidak mencatat long task. Gambar hero tetap aset lokal, dan kartu/foto penawaran hilang sesuai cleanup. Pengujian filter P06 tetap menghasilkan respons Livewire serta empty state.

`wire:navigate` dievaluasi pada kode. Entri peta saat ini menginisialisasi berdasarkan DOM sekali, memasang listener dokumen, dan memakai IntersectionObserver P03. Mengaktifkannya memerlukan cleanup dan reinisialisasi komponen. Tidak diterapkan karena belum ada pengukuran yang mendukung biaya perubahan tersebut.

### Verifikasi dan batas pengukuran

- Seluruh PHPUnit lulus 33 tes, 751 asersi pada DB terisolasi. Pint penuh, lint dua entri JS dan konfigurasi Vite, build, kompilasi Blade serta pemeriksaan whitespace lulus.
- Playwright port 8000 memeriksa P01/P02/P04/P05/P06 pada desktop/mobile kedua tema, empty state, FAQ, filter Livewire, scroll halaman, layer satelit aktual dan keluar/masuk fullscreen. Halaman bekas listing P03 diuji 404. Regresi P03 berisi data, foto, consent dan kontak memakai fixture PHPUnit terisolasi karena listing lokal sudah dibersihkan.
- Empat putaran ulang desktop/mobile menghasilkan heap setelah garbage collection 5.415.704, 5.328.200, 5.330.744 dan 5.330.624 byte. Jumlah node tetap 3.064 dan dokumen 5 pada titik ukur yang sama. Tidak ditemukan tren retensi pada sampel ini. Ini bukan jaminan bebas kebocoran untuk sesi produksi panjang.
- Tidak ada exception halaman dalam putaran navigasi. Satelit nyata berhasil memuat tile. Sesi browser ditutup. Tidak ada fixture penawaran baru yang dibuat di database lokal untuk profiling.

## M5.7.10 - Navigasi publik

Quality gate lokal **PASS**. Pengukuran klik navbar sampai URL tujuan dan kontrol halaman siap memakai Playwright CLI di port 8000 dengan aset build. Kontrol siap didefinisikan sebagai provider Alpine P01/P02 sudah terpasang atau toolbar Leaflet P06 sudah aktif. Empat putaran identik mengunjungi Katalog, Tentang Kami, Panduan, Wilayah, dan Beranda pada lebar 1440 px, cache browser biasa. Putaran pertama dicatat sebagai pemanasan dan tiga putaran berikutnya dipakai untuk median.

Baseline awal pada implementasi reload penuh memberi median hangat 648 ms. Untuk mengurangi pengaruh perubahan beban mesin, pembanding diulang pada kode final dengan link navbar biasa yang memicu reload penuh, lalu dibandingkan link `wire:navigate` pada urutan tujuan dan pemeriksaan siap yang sama. Tidak digunakan hover prefetch. Hasil median gabungan 332 menjadi 169 ms, turun sekitar 49,1%. Pengukuran memakai waktu nyata dari klik Playwright, sehingga mencakup overhead otomasi dan bukan benchmark produksi dengan throttling jaringan.

| Tujuan | Reload penuh, ms | wire:navigate, ms |
|---|---|---|
| P02 Katalog | 332 | 169 |
| P04 Tentang Kami | 276 | 117 |
| P05 Panduan | 275 | 127 |
| P06 Wilayah, toolbar siap | 367 | 230 |
| P01 Beranda | 361 | 225 |

Reload penuh membangun ulang DOM, Alpine, Livewire dan kontrol di setiap tujuan. Navigate mempertahankan runtime dan mengganti isi halaman dari respons server. Ini memperpendek bagian waktu setelah respons diterima. Tidak ada perubahan query atau skema. Form GET tetap mengirim filter sesuai kontrak URL, dan kontak eksternal memakai navigasi browser biasa. Navigasi header/footer, tautan kategori/wilayah, detail listing dan pagination memakai navigate.

### Lifecycle dan retensi

Leaflet diinisialisasi pada `livewire:navigated`, termasuk saat pertama dimuat. Setiap halaman hanya menginisialisasi root yang sama sekali. Sebelum perpindahan, instance map dihapus, IntersectionObserver preview diputus, dan AbortController melepas listener peta serta listener dokumen fullscreen/keyboard. Hasil async batas desa dan geolocation mengabaikan halaman yang sudah dilepas. Data hasil peta terakhir diperbarui pada payload DOM agar snapshot back/forward memakai pilihan yang cocok dengan daftar.

Uji navigasi pertama menemukan node dan listener bertambah setiap kunjungan ke halaman Choices. maryUI Choices/ChoicesOffline memasang listener dokumen navigasi yang tidak dilepas. Komponen lokal turunan mempertahankan renderer maryUI dan membuat listener cleanup itu sekali jalan. Efek pilihan P01 juga dilepas saat komponen Alpine dihancurkan. Regresi template memeriksa kedua renderer karena perbaikan ini bergantung pada template maryUI saat ini dan perlu ditinjau saat upgrade.

Sebelum perbaikan Choices, enam putaran menambah node dari 7.404 menjadi 36.178 dan listener dari 455 menjadi 1.360. Sesudah perbaikan, node stabil sekitar 7.380 dan listener 452. Heap setelah garbage collection pada enam putaran 6.186.064, 6.548.436, 6.774.236, 6.879.464, 7.102.584 dan 7.170.800 byte. Heap masih naik pada sampel pendek sementara node/listener stabil, dengan cache snapshot navigasi dan pemanasan runtime aktif. Ini belum membuktikan batas heap sesi produksi panjang.

### Regresi aktual

Playwright memeriksa pengulangan P01/P02/P04/P05/P06 pada 1440 dan 390 px, tema bertahan, navbar aktif, Choices P01, FAQ, empty state, tile satelit nyata, satu instance Leaflet, dan back/forward. Pilihan Paringin/Paringin Timur dipulihkan setelah kembali ke P06, lalu reset dan filter GET P02 diuji. P03 memakai HTML fixture berizin lokal melalui intersepsi browser dan foto uji karena database lokal sudah kosong setelah cleanup. Perpindahan preview P03 ke P06 dan kembali menghasilkan satu pane peta. Tidak ada penawaran ditambahkan ke DB lokal.

Seluruh PHPUnit lulus 35 tes/759 asersi, Pint penuh dan lint kedua entri JS lulus, serta build berhasil. Regresi final desktop/mobile selesai tanpa exception halaman. Sesi browser ditutup. Pengukuran P03 berdata produksi dan sesi berdurasi panjang tetap menjadi batas pemeriksaan.

Referensi lifecycle berasal dari [Livewire Navigate](https://livewire.laravel.com/docs/4.x/navigate) dan [JavaScript cleanup](https://livewire.laravel.com/docs/4.x/javascript).
