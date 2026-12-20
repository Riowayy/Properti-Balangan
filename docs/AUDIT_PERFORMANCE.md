# Global Performance V2

## Metode

Baseline aplikasi adalah commit `5816994`. Kedua putaran memakai Chrome lewat Playwright CLI, viewport 1440 × 900, aset hasil build, cache HTTP biasa, dan PHP cli-server di `127.0.0.2:8000`. Listener pengembangan yang sudah ada memakai `127.0.0.1:8000`. MariaDB uji berisi 24 penawaran dengan 12 terbit, 6 pending, 6 draf, dan 1 foto per penawaran. Rute P03 memakai penawaran terbit dengan titik berizin. Tile eksternal diblokir pada benchmark agar koneksi pihak ketiga tidak masuk sampel.

Setiap putaran membuang dua siklus pemanasan, lalu mengukur 20 klik per arah untuk P02 ↔ P06 dan A01 ↔ A02. Waktu klik berakhir setelah URL dan komponen siap serta dua frame browser. Khusus P06, kontrol dan Leaflet harus siap. Khusus A01, empat instans Chart.js harus terpasang. P95 memakai nearest rank. TTFB berasal dari timing request utama, sedangkan jumlah request menghitung request origin yang dimulai sampai titik siap. Payload utama adalah byte body HTML atau JSON tanpa header.

Router sementara mencatat autoload Composer, bootstrap Laravel, session, action, render Blade, query dan render view Livewire melalui `Server-Timing`. Blade mencakup query yang berjalan di dalam view. Kolom middleware/routing adalah residual server di luar bootstrap, session dan action, sehingga juga mencakup penyusunan pipeline dan respons. Angka antar fase yang bertumpang tindih tidak dijumlahkan. Script/style/layout Chrome diambil dari selisih counter CDP pada navigasi satu dokumen.

## Navigasi berulang

| Tujuan | Klik median / p95 sebelum (ms) | Klik median / p95 sesudah (ms) | TTFB median / p95 sebelum → sesudah (ms) | SQL median sebelum → sesudah (ms) | Query | Request origin | Body utama sebelum → sesudah (B) |
|---|---:|---:|---:|---:|---:|---:|---:|
| P06 → P02 | 416 / 529 | 229 / 355 | 288 / 374 → 153 / 248 | 38,4 → 32,1 | 9 → 9 | 1 → 1 | 78.002 → 78.002 |
| P02 → P06 | 460 / 547 | 245 / 421 | 203 / 303 → 116 / 201 | 23,9 → 23,4 | 8 → 8 | 3 → 1 | 111.999 → 112.149 |
| A02 → A01 | 247 / 296 | 227 / 261 | 149 / 174 → 131 / 168 | 27,1 → 19,8 | 9 → 9 | 1 → 1 | 101.004 → 101.004 |
| A01 → A02 | 294 / 349 | 261 / 425 | 183 / 216 → 159 / 253 | 27,0 → 9,1 | 11 → 11 | 1 → 1 | 183.551 → 183.551 |

Transfer body utama selesai sekitar 3–5 ms pada loopback. P06 menghapus 137.809 byte batas kabupaten/kecamatan dari jalur navigasi hangat. Keempat median putaran final di bawah 300 ms. P95 P02, P06 dan A02 masih melewati 300 ms. Putaran antara, setelah perubahan GeoJSON/CSS dan sebelum sumber pagination Livewire ditambahkan secara eksplisit, menghasilkan median 369/409/375/457 ms untuk P02/P06/A01/A02. Pada putaran itu A01/A02 memiliki TTFB dan Blade lebih tinggi dengan jumlah query, request, dan body yang sama. Variasi antarputaran cukup besar sehingga perubahan kode tidak dapat dianggap sebagai penyebab seluruh penurunan waktu.

| Tujuan | Bootstrap sebelum → sesudah (ms) | Middleware/routing residual (ms) | Session (ms) | Blade inklusif (ms) | Script / style / layout sebelum → sesudah (ms) |
|---|---:|---:|---:|---:|---:|
| P02 | 53 → 25 | 5 → 3 | 2,3 → 1,6 | 142 → 67 | 32 / 59 / 5 → 16 / 21 / 3 |
| P06 | 43 → 24 | 4 → 3 | 2,4 → 1,5 | 147 → 84 | 40 / 90 / 6 → 19 / 32 / 4 |
| A01 | 26 → 22 | 25 → 20 | 1,5 → 1,6 | 73 → 65 | 24 / 13 / 5 → 21 / 11 / 4 |
| A02 | 25 → 23 | 25 → 8 | 1,6 → 1,7 | 105 → 89 | 23 / 31 / 5 → 19 / 25 / 4 |

## Cakupan semua rute

Berikut pemeriksaan GET langsung pada satu sampel baseline per halaman. Waktu ini dari tahap diagnostik dan terpengaruh font, gambar, dan asset yang belum hangat. Kesimpulan lintas putaran memakai tabel navigasi.

| Halaman | TTFB (ms) | Bootstrap (ms) | Blade (ms) | SQL (ms) / query | HTML (B) | Request origin sampai siap |
|---|---:|---:|---:|---:|---:|---:|
| P01 | 232 | 53 | 167 | 50 / 5 | 125.956 | 15 |
| P02 | 418 | 59 | 112 | 45 / 9 | 78.002 | 19 |
| P03 | 198 | 37 | 55 | 8 / 7 | 31.914 | 15 |
| P04 | 185 | 55 | 109 | 0 / 0 | 35.618 | 9 |
| P05 | 163 | 49 | 103 | 0 / 0 | 43.693 | 8 |
| P06 | 187 | 36 | 139 | 15 / 8 | 111.998 | 25 |
| A01 | 184 | 30 | 89 | 42 / 9 | 101.004 | 10 |
| A02 | 223 | 25 | 127 | 31 / 11 | 183.551 | 20 |

GET langsung pada putaran final berlangsung setelah `view:cache` membersihkan dan membangun ulang templat. TTFB P01–P06 masing-masing sekitar 351, 5.142, 2.879, 1.599, 2.376, dan 8.104 ms. A01/A02 sekitar 327 dan 4.896 ms. Pada P06, sekitar 7.987 ms berada di fase Blade dan 30 ms di SQL. Dalam menit pertama benchmark, 180 berkas PHP di direktori view tercatat baru ditulis, walaupun kompilasi Blade telah dijalankan. Ini menunjukkan biaya pemuatan pertama dari templat komponen yang masih dihasilkan saat render. Sampel ini diukur terpisah dari median navigasi hangat.

## Temuan

- **Server bersama.** P04 dan P05 tetap menghabiskan waktu bootstrap dan render Blade walaupun tidak menjalankan query. TTFB pada halaman berdata juga didominasi pemrosesan PHP, terutama render Blade. Session file sekitar 1–3 ms pada navigasi hangat. Composer sudah memakai classmap teroptimasi dengan 8.861 entri. Autoload awal sekitar 0,7–1,5 ms median, dengan pemuatan kelas berikutnya masuk fase yang memintanya. HTTP cli-server memakai OPcache aktif, cache sekitar 1.217 skrip dan hit bertambah selama permintaan. Xdebug tidak dimuat. `opcache.enable_cli=Off` yang terlihat di `php -i` berlaku pada SAPI CLI terminal dan tidak menggambarkan status cli-server ini. [PHP OPcache](https://www.php.net/manual/en/book.opcache.php) · [Optimasi deploy Laravel](https://laravel.com/docs/13.x/deployment#optimization)
- **Livewire.** Tab A02 mengirim sekitar 1.011 B state dan action dalam satu POST. Respons Pending adalah 107.133 B dan render view baseline sekitar 51 ms dari TTFB 118 ms. Saat pilih Semua, respons 146.995 B dan render view sekitar 60 ms dari TTFB 133 ms. P01 merespons kontrol pencarian di Alpine sebelum submit GET. P02 memakai GET, sedangkan P06 mendapat marker dan daftar dari satu hasil server per render. Audit SQL tidak menemukan pengulangan teks query pada GET utama yang diambil. Query relasi yang terpisah sudah dimuat secara eager. [Lifecycle Livewire](https://livewire.laravel.com/docs/4.x/lifecycle-hooks)
- **Navigasi dan render browser.** Tautan memakai `wire:navigate` biasa dan tidak mengaktifkan prefetch hover. Request halaman hangat hanya satu per klik. Bundle Chart.js tetap khusus A01 dan modul Leaflet dimuat untuk P03 berizin atau P06. Tidak ada alasan dari sampel ini untuk menambah prefetch spekulatif atau memodifikasi indikator loading. Recalculate Style terutama terlihat di P06, sekitar 90 ms pada baseline, diikuti script sekitar 40 ms. Rendering browser dan kerja server sama-sama terukur, tetapi pengurangan TTFB masih menjadi peluang terbesar pada sebagian besar rute. [Livewire Navigate](https://livewire.laravel.com/docs/4.x/navigate) · [Chrome DevTools Performance](https://developer.chrome.com/docs/devtools/performance/)
- **Pemuatan aset.** P06 mengunduh lagi batas kabupaten 12.445 B dan kecamatan 125.364 B setiap kunjungan. Kini hanya GeoJSON statis yang digunakan ulang dalam runtime dokumen. URL berubah saat waktu modifikasi aset berubah, respons gagal dapat dicoba ulang, dan setiap halaman membuat layer Leaflet sendiri. Batas desa dimuat saat dipilih, lalu dicari langsung di data fitur tanpa membuat layer untuk semua desa. Marker, status persetujuan, penawaran dan hasil filter tetap berasal dari request server.
- **CSS dan lifecycle.** Tailwind kini memindai sumber Blade/JS/komponen dan templat pagination framework secara eksplisit. Penyertaan Blade hasil kompilasi membuat build membaca 330 berkas turunan sekitar 1,42 MB pada mesin ini dan mengikutsertakan kelas di luar sumber aktif. CSS utama turun 288,62 → 283,35 kB, atau 43,25 → 42,29 kB gzip. Chart.js mempertahankan satu observer tema per dashboard dengan destroy saat keluar. Leaflet melepas map, IntersectionObserver, dan listener bersinyal saat navigasi. Choices/Alpine tetap memakai cleanup yang sudah dipakai sejak audit publik dan tidak membuat runtime baru saat klik sidebar/navbar. [Audit publik](AUDIT_PUBLIC.md) · [Audit navigasi admin](AUDIT_ADMIN_NAVIGATION.md) · [Leaflet remove](https://leafletjs.com/reference.html#map-remove) · [Chart.js destroy](https://www.chartjs.org/docs/latest/developers/api.html#destroy)

## Eksperimen runtime terpisah

Klien HTTP Node menjalankan 20 GET `/panduan` per varian setelah tiga pemanasan, secara bergilir pada port 8000 dengan alamat loopback berbeda. Perbandingan dua baris pertama memakai konfigurasi lokal yang sama dan body 45.090 B. Tiga baris terakhir memakai konfigurasi uji dan router instrumentasi dengan body 43.693 B. P05 tidak melakukan query pada varian mana pun.

| Varian | Median TTFB (ms) | P95 TTFB (ms) | Median bootstrap (ms) |
|---|---:|---:|---:|
| `artisan serve` yang sudah berjalan | 66,5 | 148,4 | — |
| `php -S` dengan router framework | 64,5 | 170,1 | — |
| PHP default, dengan profiler | 65,6 | 133,2 | 20,0 |
| OPcache dimatikan untuk proses uji | 416,7 | 848,8 | 257,2 |
| Config dan route cache terisolasi | 57,1 | 120,1 | 12,0 |

Mengganti pembungkus `artisan serve` memberi sekitar 2 ms pada median dan ekor lebih panjang pada sampel ini. Keduanya memakai server bawaan PHP yang tetap dapat mengantrekan request HTML di belakang aset pada Windows. Penonaktifan OPcache memperlihatkan besarnya biaya kompilasi yang memang sudah dihindari konfigurasi awal. Cache config/rute mengurangi sekitar 8 ms bootstrap dan tidak mengubah data penawaran, tetapi pengurangan ini kecil relatif terhadap biaya Blade dan belum diuji sebagai perubahan deploy. Cache eksperimen bersifat lokal dan tidak menjadi konfigurasi proyek.

Profiler internal Livewire juga diaktifkan sementara untuk tiga POST per action pada server uji dengan cache config/rute. Rentang hidrasi mencakup verifikasi snapshot, hooks dan penerapan perubahan input. Baris ini menggambarkan biaya relatif, bukan pembanding navigasi utama.

| Action | Hidrasi (ms) | Dehidrasi (ms) | Render Livewire (ms) | HTML (B) | Snapshot (B) |
|---|---:|---:|---:|---:|---:|
| P06 Terapkan filter | 2,9–3,2 | 0,4–0,7 | 29,5–49,6 | 91.731–91.732 | 580 |
| A01 Periksa | 1,7–3,2 | 0,3 | 0 | 0 | 372 |
| A02 pilih tab | 2,3–3,6 | 0,3 | 50,0–67,2 | 101.639–139.830 | 709–713 |

Hidrasi dan dehidrasi menyumbang beberapa milidetik. Render menonjol pada action yang mengembalikan HTML, dan action Periksa sudah renderless. Sampel tidak mendukung perombakan lifecycle atau cache lintas request untuk model penawaran.

## Verifikasi browser

Playwright CLI memeriksa P01–P06 serta A01–A02 pada 1440 dan 390 px dalam tema terang dan gelap. Cakupan meliputi Choices, alur pencarian P01 ke P02, filter katalog, galeri dan preview P03, navigasi P04/P05 dan FAQ, filter kecamatan/desa P06, lokasi pengguna, fullscreen, tab dan detail A02, serta pemasangan dan pelepasan empat grafik A01. Tamu dialihkan ke login dan akun pemilik menerima 403 di A01/A02. Tidak ada exception aplikasi. P06 mengulang permintaan setelah HTTP 503 simulasi dan menghindari fetch ulang saat masuk kembali dengan versi GeoJSON yang sama. Tile OSM diintersepsi dan fallback satelit diperiksa. Kecepatan tile nyata dan penggunaan heap produksi jangka panjang berada di luar pengukuran.

Pemeriksaan CDP pada lima siklus P06 ↔ P02 mendapati jumlah listener global tetap 22 pada `document` dan 26 pada `window`, dengan jumlah per jenis event yang sama saat kembali ke P06. Hover tautan Katalog selama 350 ms menghasilkan nol request halaman.

PHPUnit lulus 41 tes dengan 866 asersi di MariaDB uji. Pint, lint JavaScript, kompilasi Blade, dan build Vite lulus. Build masih mengeluarkan peringatan Fontaine opsional.
