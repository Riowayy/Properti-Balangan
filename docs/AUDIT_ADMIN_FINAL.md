# M5.8.8 — Audit akhir admin dan autentikasi

Baseline `d178986`. Pemeriksaan mencakup A01–A06, S01, komponen bersama, controller foto, model, action, policy, Blade, Livewire, Alpine, CSS dan konfigurasi Vite. P01–P06 ikut diuji karena berbagi tema, font, aset dan aturan publikasi. Skema, dependensi, role, rute dan aturan bisnis tetap.

Perubahan lokal dropdown Kecamatan di A02 sudah ada sebelum audit. Opsi `prefer-below`, komponen select, logika posisi popover dan catatan handoff terkait tetap di working tree, di luar commit audit. Kedua pengukuran memakai perubahan lokal yang sama.

## Hasil pengukuran

Setiap pasangan menunjukkan baseline → hasil audit. Kolom siap mengukur waktu sejak navigasi sampai halaman siap diperiksa. Kolom PHP mencakup bootstrap dan penanganan request HTML. SQL menghitung query request HTML saja. Ukuran CSS dan JS dalam byte mencakup Livewire.

| Halaman | CSS + JS (B) | Request | SQL | PHP (ms) | Siap (ms) |
| --- | ---: | ---: | ---: | ---: | ---: |
| S01 login | 563.813 → 489.050 | 11 → 10 | 0 → 0 | 93,2 → 52,5 | 375 → 245 |
| A01 dashboard | 790.327 → 719.613 | 12 → 12 | 9 → 9 | 507,7 → 177,6 | 925 → 456 |
| A02 penawaran | 596.305 → 525.591 | 13 → 13 | 11 → 11 | 248,7 → 218,4 | 1.306 → 1.078 |
| A03 antrean | 596.305 → 525.591 | 11 → 11 | 10 → 9 | 210,9 → 152,2 | 509 → 394 |
| A04 tambah | 596.305 → 525.591 | 11 → 11 | 5 → 5 | 281,2 → 226,1 | 677 → 528 |
| A05 daftar | 596.305 → 525.591 | 12 → 12 | 7 → 4 | 292,8 → 169,7 | 636 → 445 |
| A05 detail | 596.305 → 525.591 | 12 → 13 | 10 → 9 | 229,3 → 190,8 | 1.118 → 826 |
| A06 kategori | 596.305 → 525.591 | 15 → 15 | 5 → 4 | 242,8 → 231,8 | 670 → 522 |
| P01 beranda | 563.813 → 555.208 | 12 → 13 | 8 → 8 | 202,3 → 166,1 | 946 → 761 |

CSS dan JS berkurang 70.714 B di setiap halaman admin yang diukur, 74.763 B di S01 dan 8.605 B di P01. P01 memuat dua stylesheet setelah pemisahan, sebelumnya satu. S01 juga memakai dua stylesheet tetapi tidak lagi meminta modul JS publik dan dependensinya. Jumlah stylesheet admin tetap dua. Request detail A05 bertambah satu pada median pengamatan. Pengukuran ini tidak mengisolasi penyebabnya.

### Cara mengulang dan batas hasil

1. Gunakan build Vite produksi, PHP server lokal di `127.0.0.2:8000`, MariaDB uji terisolasi, satu admin, satu pemilik, enam penawaran terbit dan enam menunggu pemeriksaan. Masing-masing memiliki satu WebP. Lakukan pengukuran sebelum mutasi data.
2. Gunakan Chromium lewat Playwright CLI, 1440 × 900, tema terang, cache jaringan browser dinonaktifkan lewat CDP. Buka langsung URL sesuai urutan tabel. Login admin setelah S01. Buang dua pemanasan dan ambil median tiap metrik dari tiga navigasi berikutnya di tiap URL.
3. Tunggu `load`, Alpine dan Livewire, empat canvas bergaya pada A01, `document.fonts.ready` dan dua frame animasi. Baca `performance.now()` dan jumlahkan `encodedBodySize` berkas CSS/JS dari Resource Timing. Hitung dokumen ditambah resource satu origin yang selesai saat sampel diambil. Foto lazy dapat memengaruhi hitungan.
4. Router uji sementara mencatat jumlah query dengan `DB::listen` sesudah bootstrap dan durasi sejak awal request hingga kernel mengembalikan respons melalui Server Timing. Instrumentasi sudah dilepas.

Sampel lokal kecil dan baseline selalu berjalan lebih dulu. Beban mesin, cache sistem dan waktu PHP ikut memengaruhi durasi. Angka siap bukan LCP atau estimasi produksi. Pengukuran waktu tidak memisahkan pengaruh tiap perubahan.

## Aset dan navigasi

| Keluaran Vite | Sebelum, kB (gzip) | Sesudah, kB (gzip) |
| --- | ---: | ---: |
| CSS utama | 291,70 (43,93) | 225,30 (32,17) |
| CSS publik | tergabung | 63,77 (11,93) |
| CSS admin | 32,49 (6,63) | 32,15 (6,56) |
| CSS autentikasi | tergabung | 1,50 (0,64) |
| JS aplikasi | 8,13 (3,05) | 3,88 (1,56) khusus publik |
| JS admin | tergabung | 4,16 (1,76) |

- `app.css` tetap memuat Tailwind, daisyUI, token dan gaya fokus global. CSS per layout masuk melalui [Vite Laravel](https://laravel.com/docs/13.x/vite) dan [Vite](https://vite.dev/guide/). Gaya layout tetap tersedia saat render awal. Memecah CSS lebih jauh per tab berisiko menambah request saat navigasi.
- `x-theme-init` menyatukan inisialisasi tema sebelum render, sinkronisasi setelah navigasi dan Plus Jakarta Sans di tiga layout. Hapus konfigurasi font Instrument Sans yang tidak dipakai. Tautan lewati konten tetap mendapat gaya global. Acuan [tema Tailwind](https://tailwindcss.com/docs/theme) dan [navigasi Livewire](https://livewire.laravel.com/docs/4.x/navigate).
- Modul dashboard termasuk Chart.js (194,02 kB) hanya diminta di A01. Modul peta (160,15 kB) dipakai di P06, P03 dengan koordinat yang boleh ditampilkan, dan A04 saat tab lokasi dibuka. Pengujian P03 memakai data tanpa koordinat. Kode penghancuran grafik dan pengelolaan peta yang sudah ada dipertahankan.
- Pemindaian selector dan pemeriksaan markup menemukan gaya menu nonaktif, marker details dan placeholder pada wrapper yang sudah tidak relevan. Hapus juga handler Escape lama di tabel A02 karena popover menangani keyboard. Pertahankan selector grafik dan badge yang dirangkai dinamis, variasi tema, media query, serta hook Livewire yang tidak dipanggil langsung oleh PHP.

## Temuan per modul

| Modul | Perubahan dan pemeriksaan |
| --- | --- |
| A01 | Gunakan kembali `x-admin.statistics` di A01, A02, A05 dan A06 untuk grid, ikon dan format angka. Sidebar langsung memakai rute yang sudah terdaftar. Grafik tetap memperbarui warna saat tema berubah. |
| A02 | Gunakan scope `matchingTitleOrOwner` bersama A03. Karakter khusus LIKE tetap diperlakukan sebagai teks. Filter, status dan pembatasan akses tetap berlaku. |
| A03 | Batasi kolom riwayat dan relasi wilayah. Gunakan total antrean atau riwayat untuk paginasi tanpa filter. Saat mencari atau memilih kategori, paginator menghitung hasil yang cocok. |
| A03 dan A04 | Satukan pemeriksaan izin publikasi dan WhatsApp di `Property`. Periksa waktu, pencabutan dan kecocokan nomor. `PropertyImage::storedMimeType()` memeriksa berkas dan tipe yang diizinkan untuk editor, pemeriksaan dan controller foto. Validasi unggahan memakai daftar MIME yang sama. |
| A04 | Gunakan kembali properti terotorisasi dalam satu request. Saat menyimpan, baca ulang dengan lock dalam transaksi. Gunakan relasi foto dan fasilitas dari pemeriksaan revisi serta pemilik yang dikunci. Urutkan dan indeks ulang ID fasilitas agar urutan baca tidak mengubah revisi. |
| A05 | Satu LEFT JOIN dan agregasi bersyarat menghitung total serta akun aktif dan nonaktif. Pemilik tanpa akun tetap masuk total. Batasi kolom akun dan relasi properti. Pakai total yang sudah dihitung untuk halaman daftar tanpa filter dan detail. |
| A06 | Gunakan hitungan kategori atau fasilitas yang sesuai tab untuk paginasi tanpa filter. Tetap hitung terpisah untuk hasil berfilter. |
| S01 | Login dan pengaturan kata sandi memakai CSS autentikasi dan Alpine bawaan Livewire. Pertahankan Fortify, CSRF, limiter, status akun dan pengalihan role. |

Pemeriksaan daftar mencakup relasi yang diakses dalam loop Blade, kolom kunci dan [eager loading](https://laravel.com/docs/13.x/eloquent-relationships). Tidak ditemukan kebutuhan menambah [cache lintas request](https://laravel.com/docs/13.x/cache) untuk status, izin atau master data. Scope publik tetap menentukan visibilitas. Pembacaan kategori aktif di footer publik tetap terpisah. Komponen mengikuti [Blade](https://laravel.com/docs/13.x/blade), [Livewire](https://livewire.laravel.com/docs/4.x/components) dan [maryUI](https://mary-ui.com/docs/components/input).

## Verifikasi

- Playwright CLI port 8000 membuka S01, pengaturan kata sandi, A01–A06 termasuk detail dan editor, serta P01–P06 pada 1440 × 900 dan 390 × 844 dalam Light Mode dan Neutral Dark. Tema, font, lebar dokumen, aset kondisional, menu, filter Kecamatan, reset, tab, peta dan pencarian katalog diperiksa. Tile eksternal disimulasikan. Tidak ada error JavaScript pada pengujian akhir.
- Setiap kombinasi menghasilkan satu fetch A01 → A02. Lima putaran A01 ↔ A02 di desktop mempertahankan 14 listener document dan 26 listener window. Canvas lama terlepas dan instance Chart.js dibersihkan. Dalam 432 frame, setiap shell yang teramati tetap memakai grid dan token teks admin. Ini pemeriksaan terbatas terhadap gejala FOUC dan kebocoran listener.
- Uji alur desktop mencakup login dua role, penolakan pemilik di enam rute admin (403), pengalihan tamu (302), validasi publikasi kosong, pencarian pemilik, penonaktifan dan aktivasi kategori. Filter kategori nonaktif ditolak (422) sementara detail yang sudah terbit tetap tersedia. Pengajuan tanpa izin tetap 404. Persetujuan pengajuan sah membuka detail (200) dan pengalihan kontak (302).
- PHPUnit penuh pada MariaDB uji lulus 56 tes dengan 1.278 asersi. Regresi tambahan memeriksa pencarian literal `%`, pencarian pemilik, hitungan antrean dan paginasi pemilik tanpa akun. Pint, lint PHP, `node --check`, kompilasi Blade, build Vite dan validasi Composer lulus. Audit Composer dengan lockfile dan npm melaporkan nol kerentanan.

## Pembersihan

- Hapus dua berkas di root, `e.src` dan `[e.outerHTML.slice(0`, yang hanya berisi pesan kesalahan Playwright. Hapus `public/fonts-manifest.dev.json` dari Git dan abaikan hasil generasi ulang Vite tersebut di `.gitignore`.
- Bersihkan 43 PNG sementara, 137 snapshot YAML, 60 log konsol dan 7 keluaran JSON navigasi di `.playwright-cli`. Tidak ditemukan trace. Pertahankan skrip tes yang sudah ada, dua berkas HTML, fixture permanen, konfigurasi, executable, skill dan aset aktif.
- Tutup dua sesi browser dan server uji. Hapus akun, penawaran dan WebP uji, skrip instrumentasi sementara, sesi uji, cache hasil PHPUnit, kompilasi Blade dan tiga sisa unggahan Livewire di disk tes. Log aplikasi bersama dan sesi pengguna tetap utuh.

## Penguncian Admin Workspace V1.0

Tag lokal `admin-workspace-v1.0` menetapkan baseline terkunci yang mencakup audit `8bb893b` dan commit dropdown Kecamatan `23e00a2`. Playwright CLI port 8000 memverifikasi posisi panel di bawah pemicu, pencarian, Enter, penerapan filter, Reset dan Escape di 1536 × 780 dan 390 × 720 pada Light Mode serta Neutral Dark.

PHPUnit penuh lulus 56 tes dan 1.278 asersi pada MariaDB uji. Pint, lint 152 file PHP termasuk Blade, lint enam file JavaScript, dan build Vite lulus.

Pembersihan lanjutan menghapus empat skrip pengukuran lokal (`navigation-bench.js`, `navigation-control.js`, `navigation-memory.js` dan `navigation-reload.js`), dua salinan HTML P03 dari data demo, serta artefak sesi verifikasi. Tujuh skrip pemeriksaan navigasi, peta dan halaman publik dipertahankan. `git check-ignore` mengonfirmasi perlindungan yang sudah ada untuk direktori CLI, cache, sesi autentikasi, laporan dan hasil Playwright, serta cache PHPUnit.
