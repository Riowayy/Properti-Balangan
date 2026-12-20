# Audit performa navigasi admin A01–A02

## Metode

Playwright CLI menjalankan urutan yang sama di `127.0.0.2:8000` karena listener aplikasi lokal sudah memakai `127.0.0.1:8000`. Kedua putaran memakai aset Vite hasil build, Chrome 1440 × 900, cache browser normal, dan MariaDB uji dengan 40 penawaran, empat status, dan satu foto WebP 69.310 byte per penawaran. Tidak ada perubahan data di antara putaran. Satu siklus pertama menjadi pemanasan. Setiap angka adalah median lima siklus berikutnya, dengan urutan A02 → tab Pending → filter judul sampai satu hasil → A01 → Periksa.

Klik sampai siap dihitung dari event klik hingga URL, komponen Livewire dan state tujuan siap. A01 menunggu empat canvas diinisialisasi, tab menunggu status aktif, filter menunggu jumlah hasil, dan Periksa menunggu dialog terbuka. TTFB berasal dari timing request utama Playwright. SQL mencakup seluruh query Laravel pada request utama, termasuk autentikasi, diukur melalui `DB::listen` dan `Server-Timing` pada router benchmark sementara. Request dan payload total mencakup request browser hingga 350 ms setelah siap. Payload adalah byte body respons tanpa header. Foto privat tetap diperiksa dan dilayani per request.

## Median sebelum → sesudah

| Interaksi | Klik–siap (ms) | TTFB (ms) | SQL (ms) | Query utama | Request browser | Body utama (B) | Total body (B) |
|---|---:|---:|---:|---:|---:|---:|---:|
| Sidebar → A02 | 478,7 → 475,6 | 322,86 → 321,88 | 32,22 → 15,69 | 13 → 11 | 11 → 1 | 232.938 → 180.446 | 926.038 → 180.446 |
| Tab Pending | 311,6 → 325,9 | 225,42 → 242,44 | 19,13 → 14,46 | 13 → 11 | 8 → 1 | 204.562 → 151.291 | 689.732 → 151.291 |
| Filter judul | 231,2 → 240,0 | 182,57 → 192,63 | 16,52 → 20,68 | 13 → 12 | 1 → 1 | 61.560 → 51.795 | 61.560 → 51.795 |
| Sidebar → A01 | 381,5 → 407,9 | 253,98 → 276,97 | 17,91 → 15,32 | 10 → 9 | 1 → 1 | 103.996 → 101.029 | 103.996 → 101.029 |
| Periksa A01 | 131,9 → 154,3 | 90,98 → 100,51 | 22,26 → 8,80 | 3 → 3 | 1 → 1 | 2.722 → 615 | 2.722 → 615 |

Snapshot dalam request Periksa turun dari 2.693 ke 586 byte. Request foto mendominasi transfer A02 pada baseline. Pada sampel hangat sesudah perubahan, median request foto A02 dan tab adalah nol, tetapi tujuh foto masih diminta dalam salah satu putaran tab. Jumlah request foto bergantung pada kondisi browser dan baris yang dipertahankan, sehingga angka itu tidak berlaku untuk pemuatan dingin.

## Temuan dan perubahan

- Sidebar memakai pola `wire:navigate` dari audit publik. Setelah pemanasan, perpindahan ke A01 memakai satu request halaman tanpa pengambilan ulang bundle grafik. Muatan awal langsung ke A02 tidak menyertakan bundle Chart.js. Navigasi tetap meminta data halaman baru melalui tautan sidebar. Progress bar bawaan tetap tersedia. [Audit publik](AUDIT_PUBLIC.md) · [Livewire Navigate](https://livewire.laravel.com/docs/4.x/navigate)
- Kedua halaman menjalankan hitungan tersewa terpisah dari agregasi status. Keduanya kini berbagi agregasi yang menghitung keduanya sekaligus. Hitungan publik tetap memakai `visibleToPublic()`. A02 memakai total status dari request yang sama untuk pagination tanpa filter pembatas. Filter pembatas tetap menghitung total pencarian sendiri. Relasi sudah dimuat secara eager dan log menunjukkan satu query per relasi, termasuk untuk 10 baris. A01/A02 kini memilih kolom yang dipakai daftar. [Eager loading Laravel](https://laravel.com/docs/13.x/eloquent-relationships#eager-loading)
- Tabel A02 tidak memakai fitur seleksi dan ekspansi dari tabel maryUI. Markup Blade menggunakan kelas tabel yang sama, dengan key berdasarkan ID penawaran agar Livewire mempertahankan node, thumbnail, dan komponen aksi untuk baris yang tetap ada. Tombol, dropdown, badge, drawer dan modal tetap memakai maryUI.
- A01 menyajikan statistik dan konfigurasi grafik melalui Blade. Action Periksa tetap renderless dan snapshot tidak membawa grafik maupun statistik. Satu komponen Alpine mengelola empat grafik dengan satu observer tema yang mengabaikan penetapan tema berulang. Saat bagian grafik dilepas, observer diputus dan keempat instans dihancurkan. [Lifecycle Livewire](https://livewire.laravel.com/docs/4.x/lifecycle-hooks) · [Chart.js destroy dan update](https://www.chartjs.org/docs/latest/developers/api.html)

## Bottleneck tersisa

Median klik A02 hampir sama dan A01, tab, filter, serta Periksa lebih lambat pada rangkaian ini. Pengukuran membuktikan penurunan jumlah query dan ukuran payload, tetapi belum membuktikan percepatan klik. Porsi TTFB di luar SQL masih besar. Pengukuran ini tidak memisahkan biaya bootstrap PHP, render Blade, dan antrean development server. Muatan dingin masih membawa bundle Chart.js sekitar 194 KB pada A01 serta satu foto privat per thumbnail yang dimuat pada A02. Benchmark lokal dengan 40 penawaran tidak menjelaskan perilaku di bawah beban produksi.

## Regresi browser

Playwright CLI memeriksa navigasi pada 1440 dan 390 px, serta kedua tema. Pada desktop sidebar ringkas bertahan dan grafik berubah warna saat tema diganti. Empat grafik terpasang saat masuk A01. Canvas lama terlepas dan konteks Chart.js dilepas saat pindah ke A02. Pada ponsel, drawer menutup setelah navigasi dan tab, filter, detail, Escape, dan reset berfungsi tanpa overflow. Tamu diarahkan ke login dan akun pemilik ditolak di kedua halaman. Tidak ada exception JavaScript selama pemeriksaan.

Dalam 12 siklus tambahan, listener global `window` dan `document` sama di empat titik sampel. Counter listener renderer setelah garbage collection pada putaran 1/4/8/12 adalah 162/149/149/161 dan node 13.542/6.512/6.512/9.736. Sampel ini menunjukkan fluktuasi pada sesi pendek dan belum mengukur retensi sesi produksi panjang.
