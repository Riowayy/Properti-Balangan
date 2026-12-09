# TRD v1.0

## Stack dan struktur
Laravel 13 tanpa starter kit, PHP 8.5.12 lokal, Livewire 4, Blade, Tailwind 4, maryUI 2.x, daisyUI 5, Alpine bawaan Livewire, Vite, Fortify tanpa registrasi publik, dan MariaDB 10.11.16 XAMPP. Verifikasi versi paket saat instalasi dan sertakan `composer.lock` serta `package-lock.json` pada commit yang diizinkan. Monolitik SSR, Eloquent, migrations, seeders, Laravel filesystem. Gunakan konvensi Laravel; komponen Livewire untuk form/filter/tabel, Blade untuk layout/publik. Action kecil untuk workflow lintas tabel bila berguna; jangan repository layer, event bus, SPA atau API terpisah tanpa kebutuhan.

## Bootstrap (setelah izin)
Fondasi M4 menyediakan Laravel tanpa starter kit, Livewire 4, maryUI, dan Fortify. Tampilan login sementara memakai Blade/maryUI. Fortify melayani login dan logout sesi melalui rute eksplisit. GET dan POST `/register` tertutup. Pembuatan akun oleh admin dan pemulihan kata sandi sesuai A06 masuk cakupan implementasi akun.

Integrasikan daisyUI 5 dan sumber Blade maryUI ke Tailwind 4 melalui Vite. Gunakan Alpine bawaan Livewire satu kali. Periksa versi PHP/Composer/Node, resolusi dependensi, build CSS/JS, dan login/logout. Jalankan pengujian browser sesuai [rencana tes](TEST_PLAN.md).

Acuan paket [Fortify](https://laravel.com/docs/13.x/fortify), [Livewire 4](https://livewire.laravel.com/docs/4.x/installation), dan [maryUI](https://mary-ui.com/docs/installation).

## Database dan lingkungan
Gunakan `DB_CONNECTION=mariadb` dengan ekstensi `pdo_mysql`. Jalankan MariaDB via XAMPP dan uji koneksi pada host/port yang dikonfigurasi, charset `utf8mb4`, serta DB proyek dengan akun khusus berhak minimum. Simpan kredensial di `.env` dan gunakan `.env.example` tanpa rahasia. Gunakan DB uji terpisah sebelum reset/migrasi/seed untuk melindungi DB yang sudah ada. Jalankan server lokal Laravel dan Vite bila diperlukan. Tutup proses sementara setelah verifikasi.

Konfigurasi lokal memakai `127.0.0.1:3306` dan kolasi `utf8mb4_unicode_ci`. Akun `properti_balangan_app` hanya memiliki hak baca/tulis data pada `properti_balangan`. Akun `properti_balangan_test` memiliki hak baca/tulis data dan DDL yang diperlukan pengujian pada `properti_balangan_test`. Jalankan migrasi aplikasi dengan akun administratif yang berwenang ketika fase migrasi disetujui.

Isi `.env.testing` dari `.env.testing.example` dengan kredensial dan APP_KEY khusus pengujian. PHPUnit menetapkan target MariaDB lokal, nama database dan akun uji, serta path cache konfigurasi yang terpisah. Untuk perintah Artisan dengan `--env=testing`, pastikan `.env.testing` tersedia dan cache konfigurasi aplikasi telah dibersihkan agar Laravel memuat konfigurasi uji.

Migrasi M5.4.1 menambahkan kolom role wajib pada `users` dan sembilan tabel domain baru. Migrasi role memerlukan tabel `users` kosong agar akun lama tidak mendapat role secara otomatis. Untuk database yang sudah berisi akun, siapkan pemetaan role yang disetujui sebelum penerapan migrasi. Referensi desa/kelurahan memiliki `is_active` agar pilihan aktif dapat ditampilkan tanpa menghapus data historis. Seeder M5.4.2 menyimpan Wonorejo sebagai nonaktif dan Sumber Rejeki sebagai aktif. [Sumber dan cakupan seeder](IMPLEMENTATION_PLAN.md#seeder-data-master-m542).

## Keamanan

M5.5.1 memakai satu guard sesi `web` dan satu login Fortify. Akun nonaktif menerima pesan kredensial yang sama dengan login gagal. Middleware grup `web` memeriksa akun sebelum meneruskan permintaan, termasuk ke endpoint update Livewire. Jika akun nonaktif, middleware melakukan logout, menginvalidasi sesi yang sedang dipakai, dan memperbarui token CSRF. Respons JSON mendapat 401 dan navigasi browser diarahkan ke login.

Lindungi rute privat dengan `auth:web` dan, sesuai kebutuhan, `can:access-admin` atau `can:access-owner`. Gate memeriksa role dan status dari akun tersimpan. Livewire menjalankan ulang middleware `auth` dan `can` milik rute asal. Policies minimum tersedia sejak M5.5.2. Pencabutan serentak seluruh sesi saat penonaktifan menunggu modul pengelolaan akun.

| Policy | Cakupan |
|---|---|
| Penawaran, foto, dan catatan review privat | Pemilik aktif dapat membaca penawaran miliknya, mengedit draf atau revisi, dan mengajukan draf, revisi, atau perubahan penawaran terbit lewat `submit`. Admin aktif boleh melakukan `review` pada status `pending` serta `publish` dan `delete` pada penawaran yang belum dihapus. Foto dan catatan review memakai Policy baca penawaran induk. |
| Akun dan identitas pemilik | Admin aktif berwenang membuat akun pemilik, mengelola identitas, mengaitkan akun role `owner`, dan mereset atau menonaktifkan akun pemilik. Akun aktif dapat memperbarui profilnya sendiri. Perubahan kontak publik melalui admin setelah konfirmasi. |
| Master data | Admin aktif mengelola kategori dan fasilitas. FK melindungi data yang masih direferensikan. Wilayah berasal dari referensi Balangan yang tervalidasi. |

Jalankan kembali otorisasi dan validasi pada setiap mutasi. Jangan menerima role, ID pemilik, status, waktu persetujuan atau penanda hapus dari mass assignment. Gunakan CSRF framework, Blade ter-escape dan query terikat. Rate-limit login, hash kata sandi, dan regenerasi sesi saat login. Proses reset dibantu admin dan menonaktifkan sesi lama akun terkait. Nonaktifkan debug produksi dan arahkan document root ke `public`.

Ambil daftar pemilik melalui relasi `User::propertyOwner` dan `PropertyOwner::properties` milik akun yang sedang login. `viewAny` hanya mengizinkan membuka daftar. Untuk detail dan action, muat target dari database dan jalankan Policy sebelum mengakses atau mengubah data. Mutasi foto dan catatan review dilakukan melalui tindakan pada penawaran. Publikasi dan perubahan status tetap memerlukan validasi dan transaksi bisnis. Query Eloquent standar menyembunyikan penawaran terhapus. Saat alur penghapusan diterapkan, isi `deleted_at` dan `deleted_by` bersama dalam satu pembaruan sesuai CHECK database.

### Pembuatan akun admin

Setelah migrasi pengguna diterapkan, pastikan koneksi Artisan mengarah ke database yang dituju. Dari root proyek, jalankan perintah berikut di terminal interaktif.

```sh
php artisan admin:create
```

Masukkan nama (maksimal 150 karakter) dan email unik. Spasi di tepi nama dan email dibuang, lalu email disimpan dalam huruf kecil. Masukkan dan ulangi kata sandi pada prompt tersembunyi. Kata sandi minimal 6 karakter tanpa syarat huruf kapital, huruf kecil, angka, atau simbol. Batas bcrypt adalah 72 byte dan karakter NUL ditolak. Perintah menyimpan hash dan menetapkan role `admin` serta status aktif. Jika input ditolak, perbaiki input lalu jalankan ulang perintah.

Pembuatan akun admin dan modul pengelolaan akun berikutnya menggunakan aturan bersama `Password::defaults()` dari `AppServiceProvider` untuk kata sandi baru. Sertakan validasi `required` dan `confirmed` saat membuat atau mereset kata sandi, lalu simpan hash. Fortify membatasi login hingga lima percobaan per menit per kombinasi email dan IP.

## Media
Validasi unggahan sebelum kompresi dan penyimpanan. Batasnya 1–5 foto saat pengajuan/publikasi dan maksimal 2 MB (2048 KiB) per foto. Verifikasi isi dan ekstensi JPG/JPEG/PNG/WebP. Usulan teknis memakai GD untuk kompresi server otomatis sambil menjaga rasio gambar dan urutan awal. Foto pertama menjadi utama. Jika kompresi gagal, batalkan perubahan berkas dan transisi status.

Simpan foto dengan nama acak di disk privat. Akses melalui controller yang menerapkan scope publik atau Policy dashboard. Hindari URL penyimpanan permanen dan cache yang tetap menyajikan foto tersembunyi. Bersihkan berkas yatim setelah commit dan berkas unggahan baru bila transaksi gagal. Soft delete mempertahankan metadata serta berkas dan segera menutup akses foto publik.

## Query dan UI
Gunakan dropdown kecamatan dan desa/kelurahan bertingkat. Saat kecamatan berubah, kosongkan pilihan desa/kelurahan sebelumnya, lalu validasi pasangan lokasi dan alamat lengkap di server. Filter rentang harga harus memilih periode yang sama dengan penawaran. Gunakan satu harga rupiah bulat dan satu periode tersimpan (`monthly`/`yearly`). Gunakan pagination dan eager loading foto utama/kategori untuk katalog.

P02 memakai satu scope `visibleToPublic` sesuai [ERD](ERD.md) pada katalog, detail, foto privat, dan pengalihan WhatsApp. Foto dan halaman publik memakai `Cache-Control: private, no-store` agar pembaruan visibilitas berlaku saat permintaan berikutnya. Form GET membawa filter melalui URL, memvalidasi pasangan wilayah, dan membatasi filter serta pengurutan harga ke periode yang dipilih. Katalog memuat sembilan properti per halaman dengan foto utama, lokasi, kategori, dan fasilitas. Rekam persetujuan dan perubahan status melalui transaksi sesuai A04–A05 saat pengelolaan penawaran diterapkan.

P03 V1.2 menambah dua kolom nullable untuk jumlah kamar. Setelah kategori tervalidasi, form A04/O02 menggunakan `Property::setRoomCounts()` untuk menerima hanya bilangan bulat nonnegatif dalam batas skema dan menolak spesifikasi yang terisi pada kategori yang tidak relevan. `roomCounts()` membedakan NULL dan 0 serta menyaring berdasarkan kategori pada pembacaan publik. `PublicPropertyMap` mengambil kedua spesifikasi dari scope publik yang sama.

Dropdown pengurutan katalog memakai disclosure `details` dengan tombol pilihan. Pilihan harga tanpa periode menampilkan petunjuk pada panel filter. Pilihan sah mengirim form GET yang sama tanpa parameter halaman. SQL membandingkan harga dalam periode yang sama, dengan `published_at` dan `id` sebagai pengurutan lanjutan yang stabil.

## Aset Vite untuk preview lokal

Untuk memeriksa tampilan di port 8000, jalankan `npm run build` dan buka aplikasi Laravel dengan `VITE_HMR=false` (default). Laravel membaca manifest build sekalipun `public/hot` masih ada. HMR hanya aktif di lingkungan `local` jika `VITE_HMR=true` dan Vite sedang berjalan. Bila konfigurasi Laravel pernah di-cache, jalankan `php artisan config:clear` setelah mengganti mode.

`resources/js/app.js` mengimpor `resources/css/app.css`, termasuk CSS P06 melalui rantai import Tailwind. Blade memanggil entri JS agar Vite memuat CSS melalui modul saat HMR dan mengeluarkan tautan CSS hasil build saat preview. `property-map.js` dipakai P06 dan kartu P03 yang memiliki koordinat publik. Untuk diagnosis, cek URL aset di browser, status HTTP dan tipe konten CSS, lalu pastikan computed style hero dan posisi peta pada server yang dipakai pengguna.

## Fondasi geospasial P06 (M5.7.7A)

- `Property::setLocationCoordinates()` memvalidasi pasangan WGS84 dengan maksimum enam desimal dan mengosongkan persetujuan ketika titik berubah. Alur admin yang diotorisasi akan memanggil `recordLocationConsent()`. Pemanggilan `publicCoordinates()` didahului scope `visibleToPublic` di P03 dan `PublicPropertyMap`. Serialisasi model bawaan menyembunyikan koordinat dan metadata izin.
- `PublicPropertyMap::get()` menghasilkan daftar, marker berizin, total, jumlah bertitik, dan hitungan per wilayah/kategori dari hasil publik yang sama. Livewire `PropertyExplorer` memvalidasi pasangan kode wilayah aktif, kategori, periode, dan rentang rupiah bulat. Harga hanya dibandingkan dalam periode terpilih. Event hasil memperbarui Leaflet di dalam `wire:ignore`. Foto dan detail memakai rute P02/P03 dengan pemeriksaan visibilitas yang sama.
- Entri Vite `resources/js/property-map.js` memakai Leaflet 1.9.4 dan markercluster 1.5.3. Basemap jalan memakai tile OSM, atribusi terlihat, Referer browser, dan cache HTTP bawaan. Jangan melakukan prefetch atau unduh tile massal. [Kebijakan tile OSM](https://operations.osmfoundation.org/policies/tiles/).
- GeoJSON memakai urutan `[longitude, latitude]` dan Leaflet menerima marker dalam urutan `[latitude, longitude]`. [Data batas P06](GEO_P06.md)

## Satelit dan lokasi pengguna (M5.7.7C)

- Isi `MAPTILER_API_KEY` di `.env` lokal dengan browser key proyek dari paket Free. Atur **Allowed HTTP origins** di MapTiler Cloud untuk origin yang dipakai, misalnya `http://127.0.0.1:8000`. Tambahkan origin lain hanya jika diperlukan. Key terlihat di browser sebagaimana desain API ini, sehingga pembatasan dilakukan di penyedia. Key tidak disimpan di Git. Jika konfigurasi pernah di-cache, bersihkan cache agar perubahan `.env` terbaca. [Panduan API key](https://docs.maptiler.com/guides/developer/credentials/api-key/) ? [Paket Free](https://www.maptiler.com/cloud/pricing/)
- Leaflet memuat tile raster resmi `maps/satellite-v4` sebagai JPG 512 piksel dengan `zoomOffset: -1`. Atribusi teks MapTiler/OSM dan logo paket Free hanya muncul pada layer satelit. Permintaan langsung dari browser dengan Referer berbasis origin. Key kosong atau peristiwa `tileerror` (termasuk kuota, key ditolak, dan gangguan jaringan) mengaktifkan OSM tanpa membangun ulang peta atau layer data. [Leaflet](https://leafletjs.com/reference.html) ? [Contoh MapTiler Leaflet](https://docs.maptiler.com/leaflet/examples/detect-retina/) ? [Atribusi](https://docs.maptiler.com/guides/map-design/attribution/add-attribution/)
- P03 memuat preview hanya ketika area kartu mendekati viewport dan titik lolos `publicCoordinates()`, termasuk titik demo yang memenuhi persetujuan saat `APP_ENV=local`. Preview demo berlabel Lokasi Ilustrasi dan Google Maps tetap menggunakan alamat. Preview memakai Leaflet yang sama dan tautan Google Maps memakai Maps URL publik. Tanpa titik publik, hanya alamat dan tautan pencarian berbasis alamat yang tersedia.
- P06 memakai `getCurrentPosition()` setelah klik, membutuhkan HTTPS atau localhost, dan memiliki timeout 10 detik. Posisi diuji terhadap poligon kabupaten di browser, termasuk multipoligon dan lubang poligon. Titik dan lingkaran akurasi ada di memori peta. Jika titik berada di luar area yang sedang terlihat, tampilan kembali ke bounds kabupaten yang tetap. Koordinat pengguna tidak dipakai sebagai pusat permintaan tile, dikirim, atau disimpan. [Geolocation API](https://developer.mozilla.org/en-US/docs/Web/API/Geolocation_API)

P06 mengaktifkan `scrollWheelZoom` ketika masuk fullscreen native atau mode layar penuh pengganti, lalu menonaktifkannya saat keluar. Handler zoom klik ganda dan sentuh tetap memakai Leaflet. `invalidateSize()` menyesuaikan viewport pada transisi tanpa membangun ulang instance peta.

## Deployment dan verifikasi
Hosting belum dipilih. Verifikasi PHP, ekstensi, MariaDB, document root, HTTPS, izin file, env dan backup sebelum deployment. Feature tests dan browser Playwright wajib untuk UI terdampak. Black Box manual tetap menjadi hasil penelitian. Lihat [audit final fondasi M5.6](IMPLEMENTATION_PLAN.md#audit-final-fondasi-m56) dan [rencana tes bisnis](TEST_PLAN.md).

Navigasi publik M5.7.10 memakai `wire:navigate` pada tautan internal. Modul peta memakai lifecycle navigated/navigating dan membuang map serta observer sebelum pergantian halaman. Choices publik memakai komponen turunan dengan listener cleanup sekali jalan. Lihat [audit navigasi](AUDIT_PUBLIC.md).

## Dashboard Admin A01 (M5.8.1)

`/admin/dashboard` adalah tujuan default admin aktif setelah login. Rute memakai `auth:web` dan `can:access-admin`. Komponen Livewire memeriksa akses admin pada setiap permintaan serta Policies penawaran, pemilik dan akun. Aksi Periksa memeriksa Policy `review` per penawaran.

Statistik dan grafik menghitung penawaran yang belum dihapus. Sedang Tayang memakai `visibleToPublic()`. Properti Tersewa memakai ketersediaan yang telah disetujui. Total Pemilik menghitung identitas, termasuk pemilik tanpa akun. Tren memakai `created_at` untuk bulan berjalan dan lima bulan sebelumnya. Daftar pending memakai `updated_at` sebagai waktu pengajuan karena skema saat ini tidak mempunyai `submitted_at`.

Entri Vite dashboard memuat Chart.js untuk `x-chart` maryUI hanya di A01. Tema memperbarui warna grafik tanpa membuat instans baru. Pelepasan komponen menghancurkan instans dan observer tema. [Baseline A01](../DESIGN.md#a01--dashboard-admin-v22)

## Kelola Penawaran A02 (M5.8.2)

Daftar dan foto admin memerlukan sesi aktif serta izin `access-admin`. Livewire memeriksa Policy `viewAny`, `view`, dan `delete` pada operasi yang sesuai. Rute foto admin memeriksa Policy foto dan hubungan foto dengan penawaran sebelum memakai pemeriksaan MIME dan streaming privat yang juga dipakai katalog.

Statistik serta jumlah tab mencakup seluruh penawaran yang belum dihapus sebelum filter. Sedang Tayang memakai `visibleToPublic()`, sementara Tersewa menghitung status ketersediaan yang disetujui. Filter tervalidasi diterapkan melalui form dan memulai hasil dari halaman pertama. Relasi tabel dimuat bersama dalam pagination 10 data. Urutan memakai `created_at` dengan `id` sebagai pembanding kedua.

Soft delete mengunci baris lalu menyimpan `deleted_at` dan `deleted_by` dalam satu pembaruan. Catatan penawaran serta media privat dipertahankan. [Baseline A02](../DESIGN.md#a02--kelola-penawaran-v10)
