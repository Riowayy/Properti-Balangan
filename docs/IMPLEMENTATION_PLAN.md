# Roadmap dan gerbang implementasi
| Fase | Tugas | Gerbang |
|---|---|---|
| M0 | Audit Windows, DB, CLI | Selesai audit dasar berdasarkan terminal; bukan tes aplikasi |
| M1 | Pilih UI library dan database | maryUI dan MariaDB disetujui |
| M2 | PRD, business rules, ERD | Keputusan A01–A06 dikunci pada M5.2 dan skema domain diterapkan di database uji pada M5.4.1. |
| M3 | Siapkan repo dan dokumentasi | Audit M3.1 mengonfirmasi paket dokumen dan skill di workspace. M3.3 menyiapkan Git dan commit baseline dokumentasi serta skill. Bootstrap aplikasi masuk M4. |
| M4 | Bootstrap Laravel tanpa starter kit, Livewire 4, maryUI, Fortify, MariaDB | Gerbang fondasi lulus [audit M4.6](#audit-m46) dan dikonfirmasi ulang pada [audit M5.6](#audit-final-fondasi-m56). |
| M5 | UI/UX dan finalisasi aturan | M5.2 menyelaraskan A01–A06, ERD, RBAC, dan rencana tes. Baseline visual per halaman masih menunggu gambar referensi dan persetujuan di DESIGN.md. |
| M6a | Fondasi data dan akses | Skema, data master, RBAC, model, relasi, Policies minimum, dan perintah pembuatan admin telah diaudit pada [M5.6](#audit-final-fondasi-m56). Pengguna mengonfirmasi login admin pengembangan. Pengelolaan akun melalui aplikasi menunggu tahap berikutnya. |
| M6b | Pengajuan pemilik | Draf, submit, satu harga/periode, dropdown wilayah, kompresi foto dan fasilitas. Uji browser dan Feature tests. |
| M6c | Review admin | Antrean, persetujuan/revisi, dua bukti persetujuan pemilik dan publikasi langsung. Uji transisi dan penolakan review kedaluwarsa. |
| M6d | Katalog publik | P02 menyediakan filter, pagination, tampilan detail, WhatsApp, dan akses media sesuai scope publik pada M5.7.3–M5.7.4. |
| M6e | Pembaruan | Semua pengajuan perubahan pemilik memerlukan review, termasuk status dua arah. Admin dapat mengelola langsung setelah cek dan izin, serta melakukan soft delete. Uji visibilitas dan akses URL langsung. |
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

Saat audit M4.6, migrasi hanya dijalankan oleh PHPUnit pada database uji terisolasi. Database pengembangan tetap kosong. Login umum dan penutupan registrasi memverifikasi sebagian BB01–BB02. Pembatasan role admin/pemilik, akun nonaktif, dan Policies belum tersedia. Kasus terkait role dan alur bisnis belum diuji.

## Finalisasi M5.2

[A01–A06](BUSINESS_RULES.md) sudah ditetapkan. [ERD](ERD.md) mengusulkan satu harga rupiah bulat dan satu periode per penawaran, FK desa/kelurahan, catatan kedua persetujuan, versi pengajuan, dan soft delete oleh admin. [TRD](TRD.md) menetapkan rancangan RBAC/Policies, dan [TEST_PLAN](TEST_PLAN.md) mencakup kriteria baru.

Pemeriksaan rancangan mencocokkan 10 tabel dan 13 relasi ERD dengan FK serta memeriksa tautan dokumentasi. Pemeriksaan baca-saja mengonfirmasi CHECK aktif pada MariaDB 10.11.16 dan dukungan JPEG, PNG, serta WebP pada GD lokal. Constraint skema bisnis dan Policies perlu diuji setelah implementasi.

Sebelum implementasi, verifikasi sumber resmi daftar kecamatan dan desa/kelurahan untuk seed. Baseline visual masih membutuhkan referensi yang disetujui. Gerbang fondasi role M4 tetap terbuka. Pekerjaan M5.2 hanya mengubah dokumentasi dan skill proyek. Tidak ada fitur, migrasi, atau hasil Black Box baru.

## Verifikasi M5.4.1

Sepuluh migrasi [skema domain](ERD.md) memperluas `users` dan menambah sembilan tabel, termasuk `villages.is_active`. Pada MariaDB 10.11.16 di `properti_balangan_test`, PHPUnit lulus 8 tes dengan 179 asersi. Pemeriksaan mencakup CHECK, UNIQUE, indeks, dan 13 FK dengan pembatasan penghapusan.

Rollback sepuluh migrasi memulihkan sembilan tabel scaffold dan definisi awal `users`. Satu akun uji lama membuktikan migrasi role berhenti sebelum mengubah skema. Setelah akun uji dibersihkan, sepuluh migrasi berhasil diterapkan ulang. Database pengembangan tetap memiliki nol tabel. Tahap ini belum mencakup pengujian UI atau Black Box.

## Seeder data master M5.4.2

Seeder bawaan Laravel membaca cuplikan lokal [kode dan nama wilayah Balangan](../database/seeders/balangan.csv). Isinya diambil dari awalan `63.11` pada transkripsi kode Kemendagri yang dipatok di commit `55a496d3662bf173a65d6860f75ed6be625f2430`. Dasar referensi ialah Kepmendagri 300.2.2-2138 Tahun 2025 dan perubahannya, Kepmendagri 300.2.2-2430 Tahun 2025. [Kepmendagri 2138](https://peraturan.bpk.go.id/Details/322942/keputusan-mendagri-no-nomor-30022-2138-tahun) · [Kepmendagri 2430](https://peraturan.bpk.go.id/Details/322912/keputusan-mendagri-no-30022-2430-tahun-2025) · [Transkripsi yang dipakai](https://github.com/cahyadsn/wilayah/blob/55a496d3662bf173a65d6860f75ed6be625f2430/db/wilayah.sql).

Cuplikan memuat 8 kecamatan, 154 desa, dan 3 kelurahan. BPS Balangan mencatat 156 desa/kelurahan, termasuk 20 di Juai. Perbup Balangan 20/2025 Pasal 5 mencantumkan Wonorejo (`63.11.01.2020`) dan Sumber Rejeki (`63.11.01.2021`) secara terpisah. Atas keputusan proyek, Wonorejo tersimpan sementara sebagai nonaktif dan Sumber Rejeki aktif. Status pilihan aplikasi ini dapat ditinjau jika ada pemutakhiran resmi. [Tabel BPS Balangan 2025](https://balangankab.bps.go.id/id/statistics-table/3/YkVWWFUyNTJTVTloVGpCeFdFVTNaMk5wUzFaUFFUMDkjMw%3D%3D/jumlah-desa-lt-sup-gt-1-lt--sup-gt--kelurahan-menurut-kecamatan-di-kabupaten-balangan--2023.html) · [Perbup Balangan 20/2025 Pasal 5](https://jdih.balangankab.go.id/dokumen/peraturan-bupati-20-2025-peraturan-bupati-balangan-nomor-20-tahun-2025-tentang-peta-batas-desa-di-wilayah-kecamatan-juai-1245.pdf#page=5).

Kategori awal adalah Rumah, Kos, Tanah, dan Ruko. PRD F01/F04/F07 menetapkan penggunaan fasilitas dan pengelolaannya oleh admin. Pilihan awal proyek adalah Air Bersih, Listrik, Parkir, Kamar Mandi, Dapur, dan Wi-Fi. Seeder menyelaraskan wilayah berdasarkan kode dan mencocokkan kategori serta fasilitas berdasarkan nama unik dalam satu transaksi. ID dan timestamp baris yang sudah ada tetap sama, dan entri di luar daftar tetap tersimpan.

`MasterDataSeederTest` lulus dengan 25 asersi di `properti_balangan_test`. Uji menjalankan seeder dua kali, memeriksa jumlah per kecamatan, kecocokan FK dengan awalan kode desa/kelurahan, status aktif, serta kesamaan seluruh baris master setelah eksekusi ulang. Tabel akun, pemilik, penawaran, foto, pivot fasilitas, dan review tetap kosong.

## Penerapan database pengembangan M5.4.3

Artisan `migrate` dan `db:seed` berhasil dijalankan pada `properti_balangan` dengan `properti_balangan_migration@127.0.0.1`. Haknya terbatas pada `ALTER`, `CREATE`, `INSERT`, `SELECT`, dan `UPDATE` di schema itu. Akses ke database uji ditolak (1044). Kredensial sementara hanya dipakai di proses migrasi. Akun migrasi dikunci kembali dan koneksi baru ditolak (4151). Aplikasi tetap memakai `properti_balangan_app`.

Pada percobaan awal, facade Schema masih mengarah ke akun aplikasi, sehingga CREATE ditolak dan hanya tabel pencatat migrasi kosong yang terbentuk lewat akun migrasi. Setelah koneksi diselaraskan, `migrate` biasa melanjutkan dari tabel pencatat tersebut. Verifikasi baca-saja melalui koneksi aplikasi Laravel menemukan 13 migrasi tercatat, 18 tabel, dan 13 FK domain dengan `ON DELETE RESTRICT`. Seluruh 157 entri desa/kelurahan cocok dengan sumber lokal dan kecamatannya. Data master mencakup 8 kecamatan, 4 kategori, dan 6 fasilitas. Wonorejo satu-satunya entri nonaktif. Tabel akun pengguna dan data bisnis kosong.

## Fondasi RBAC dan akun aktif M5.5.1

Role akun memakai enum `admin` dan `owner`. Login tunggal Fortify menolak akun nonaktif dengan pesan kredensial umum. Gate `access-admin` dan `access-owner` mengotorisasi role aktif. Middleware grup `web` mengakhiri sesi akun nonaktif pada permintaan berikutnya, termasuk update Livewire. Pengelolaan akun dan Policies per objek tetap dijadwalkan pada tahap berikutnya.

PHPUnit lulus 12 tes dan 268 asersi di database uji terisolasi. Cakupan mencakup login dua role, penolakan akses silang, rate limiting, pemeriksaan role ulang pada endpoint Livewire, dan invalidasi sesi serta token CSRF saat akun nonaktif. Playwright CLI memverifikasi login/logout admin di desktop, login pemilik di mobile, dan perpindahan sesi lama ke login setelah pemilik dinonaktifkan. Login ulang pemilik ditolak. Console bebas error dan fixture uji dibersihkan. [Detail teknis](TRD.md#keamanan).

## Model domain dan Policies M5.5.2

Model Eloquent memetakan relasi ERD, termasuk pemilik tanpa akun, fasilitas many-to-many, urutan foto dan pengguna yang tercatat dalam audit. Policies memeriksa role aktif, kepemilikan, status penawaran, dan soft delete. Tes MariaDB memakai route model binding dan Gate melalui rute khusus tes untuk memverifikasi IDOR. Validasi dan transaksi bisnis, scope publik, serta UI mengikuti tahap modul terkait. [Detail Policies](TRD.md#keamanan) · [Cakupan tes](TEST_PLAN.md#pelaksanaan-teknis).

PHPUnit lulus 16 tes dengan 451 asersi di `properti_balangan_test`, termasuk regresi login dan Livewire. Lint PHP dan Pint lulus. Verifikasi M5.5.2 dilakukan pada model, Policy, dan rute khusus tes.

## Perintah Artisan admin M5.5.3

`php artisan admin:create` menyediakan pembuatan akun admin aktif melalui terminal interaktif. PHPUnit lulus 22 tes dengan 509 asersi di `properti_balangan_test`. Cakupan meliputi validasi nama, email unik dan normalisasi, kekuatan serta konfirmasi kata sandi, hash tersimpan, login Fortify, dan penolakan mode noninteraktif. Lint PHP, Pint, dan bantuan Artisan terverifikasi. Seluruh pembuatan akun untuk verifikasi berlangsung di database uji. [Cara penggunaan](TRD.md#pembuatan-akun-admin).

## Audit final fondasi M5.6

Audit lokal 5 Desember 2026 memeriksa baseline `6b191a8`. Login admin pengembangan dikonfirmasi oleh pengguna. Codex memeriksa koneksi pengembangan secara baca-saja dan menjalankan tes autentikasi dengan akun uji.

| Cakupan | Hasil aktual |
|---|---|
| Stack | PHP 8.5.12, Laravel 13.45.0, Livewire 4.4.11, maryUI 2.9.11, Fortify 1.44.0, Tailwind CSS 4.3.5, daisyUI 5.8.3, Vite 8.4.1, MariaDB 10.11.16. |
| Build dan dependensi | Validasi Composer, pemeriksaan syarat platform, build Vite, lint 67 berkas PHP, dan Pint lulus. Audit Composer dan npm tidak melaporkan kerentanan. Build menampilkan peringatan paket fallback font opsional `fontaine`. |
| Isolasi database | Koneksi Laravel mengonfirmasi database dan akun pengembangan serta pengujian yang terpisah. Kedua koneksi memakai `utf8mb4` dan `utf8mb4_unicode_ci`. Percobaan mengganti database ke lingkungan lain ditolak (1044) pada kedua arah. |
| Regresi PHPUnit | 22 tes lulus dengan 508 asersi di `properti_balangan_test`. Cakupan mencakup login Fortify, role/status akun dan sesi lama, pembatasan Livewire, skema, data master, relasi Eloquent, dan Policies untuk kepemilikan, IDOR, status penawaran, serta soft delete. `admin:create` diuji untuk email unik, kata sandi minimum 6 karakter, konfirmasi, hash, status aktif, dan autentikasi hasil pembuatan. |
| Playwright CLI 0.1.22 di Chrome | Admin desktop 1366 × 768 dan pemilik mobile 390 × 844 lulus login/logout, pembatasan role, dan pembaruan Livewire (200) dengan satu inisialisasi Alpine. Form memakai CSS hasil build dan tidak meluber. CSRF tanpa token ditolak (419), GET/POST registrasi tertutup (404), dan percobaan login keenam ditolak (429). Console tidak mencatat error. Akun sementara, sesi browser, dan server audit dibersihkan. |

Gerbang M4 terverifikasi ulang. Rute diagnostik hanya tersedia pada server audit sementara. Policies minimum siap dipanggil oleh modul bisnis saat diterapkan. Pengelolaan akun melalui aplikasi, pencabutan serentak seluruh sesi, dan hasil Black Box penelitian tetap mengikuti tahap terkait.

## P02 katalog publik M5.7.3

Katalog, detail dasar, foto, dan pengalihan WhatsApp memakai scope publik yang sama. Pencarian dari P01 diteruskan ke P02 dan filter dibuat dapat dibagikan lewat URL. `FacilitySeeder` menambah enam nama ke database pengembangan sehingga kedelapan pilihan final tersedia. Empat entri historis, ID fasilitas lama, dan relasi penawaran tetap tersimpan. Penawaran contoh hanya digunakan pada MariaDB pengujian. [Baseline P02](../DESIGN.md#p02--katalog-properti) · [Cakupan tes](TEST_PLAN.md)

## P03 detail properti M5.7.4

P03 V1.2 menambahkan spesifikasi kamar opsional. Migrasi berhasil diterapkan, di-rollback, dan diterapkan ulang pada MariaDB uji sebelum diterapkan lokal. Data lama dipertahankan dan hanya fixture demo yang kemudian diisi lewat seeder. Playwright pada port 8000 membandingkan urutan tiga pilihan P02 dengan data MariaDB, lalu memeriksa reset pagination, breadcrumb, kartu dan popup P06, serta kedua tema pada 1440 dan 390 px. PHPUnit lulus 30 tes dengan 704 asersi.

P03 menyajikan galeri responsif hingga lima foto, modal pembesar, breadcrumb yang membawa filter asal, harga/periode, detail penawaran, fasilitas, alamat, identitas pemilik dan WhatsApp. Tidak ada data baru atau aturan visibilitas baru: detail, foto, dan kontak tetap memakai `visibleToPublic`. [Baseline P03](../DESIGN.md#p03--detail-properti) · [Cakupan tes](TEST_PLAN.md).

Build Vite dan Pint lulus; seluruh PHPUnit lulus 25 tes/608 asersi, termasuk `PublicCatalogTest` 3 tes/100 asersi di MariaDB uji. Playwright memverifikasi 1536 px dan 390 px, tema terang/Neutral Dark, galeri lima foto, modal Escape/panah, navigasi breadcrumb dengan filter, tujuan WhatsApp, dan tidak ada overflow. Asset CSS/font dimuat dari manifest build; tidak ada `public/hot`. Fixture dan berkas sementara dibersihkan. Browser eksternal WhatsApp berakhir di nomor pemilik uji; pesan console hanya berasal dari web app WhatsApp yang tidak mendukung manifest/handler browser uji.

## P06 fondasi geospasial M5.7.7A

Migrasi diterapkan, di-rollback, dan diterapkan ulang di `properti_balangan_test` sebelum diterapkan ke `properti_balangan`. Hash kolom lama atas 12 penawaran, 8 kecamatan, dan 157 desa/kelurahan lokal identik sebelum dan sesudah migrasi. Titik dan persetujuan lama tetap kosong. Dua eksekusi seeder demo pada fixture uji menghasilkan 12 titik berlabel tanpa duplikasi.

Pint, build Vite, kompilasi Blade, dan PHPUnit (27 tes, 644 asersi) lulus. Playwright memeriksa pin berizin, fallback alamat setelah pencabutan pada ponsel, pemuatan tiga layer BIG lokal, cluster, ikon, zoom, dan atribusi dari bundle di browser. Tile eksternal diintersepsi selama pengujian. Tahap B menyiapkan halaman dan alur P06. [Data batas](GEO_P06.md) · [Baseline P06](../DESIGN.md#p06--wilayah)

## P06 Interactive Property Explorer M5.7.7B

Perbaikan asset loading di port 8000 menemukan `public/hot` memintas manifest build. Saat CSS diminta langsung dari server dev, aturan P06 tidak terpasang pada browser: hero menjadi blok, judul 16 px, dan peta mulai sekitar 1.239 px dari atas. Preview kini memakai build secara default. HMR perlu opt-in, dan CSS dimuat dari entri JS Vite. [Panduan aset](TRD.md#aset-vite-untuk-preview-lokal)

Enam tangkapan aktual di port 8000 dibandingkan dengan mockup pada 1440×900, 1280×800, dan 390×844 dalam dua tema. Tile OSM dimuat langsung. Peta desktop terlihat utuh dari koordinat vertikal 371–830 px dan 360–768 px. Drawer dan popup diperiksa di browser, dengan titik ilustratif khusus verifikasi popup karena data lokal belum memiliki titik publik. Pemeriksaan aset P01–P05 dan PHPUnit (29 tes, 671 asersi) lulus.

`/wilayah` menghubungkan pilihan wilayah bertingkat, kategori, periode dan rentang harga ke satu query publik untuk daftar, ringkasan dan marker. Peta jalan menampilkan batas BIG, cluster, dan popup, dengan drawer untuk filter dan hasil pada ponsel. Playwright memuat tile OSM nyata dan memverifikasi kedua tema pada 1440 dan 390 px, filter hingga tingkat desa, hasil kosong, reset, zoom, fullscreen, popup foto melalui rute publik, serta navigasi P01–P05. Mode satelit masuk tahap C. [Desain P06](../DESIGN.md#p06--wilayah) · [Cakupan tes](TEST_PLAN.md)

## A01 Dashboard Admin M5.8.1

`/admin/dashboard` menyediakan layout admin bersama, statistik, grafik dan daftar pending terbaru. Aksi Periksa menampilkan ringkasan yang dilindungi Policy. Pengelolaan akun, penawaran, master data dan keputusan pemeriksaan mengikuti gerbang masing-masing. [Baseline A01](../DESIGN.md#a01--dashboard-admin-v22) · [Rancangan teknis](TRD.md#dashboard-admin-a01-m581)

## A02 Kelola Penawaran M5.8.2

`/admin/properti` menyediakan daftar, filter, detail baca saja, dan soft delete admin. Alur pembuatan, penyuntingan, serta pemeriksaan masuk tahap A04 dan A03. [Baseline A02](../DESIGN.md#a02--kelola-penawaran-v10) · [Rancangan teknis](TRD.md#kelola-penawaran-a02-m582)

## A03 Pemeriksaan Penawaran M5.8.3

`/admin/pemeriksaan` membuka antrean dengan preview sesuai [baseline A03](../DESIGN.md#a03--pemeriksaan-penawaran-v22). A01 dan A02 menautkan pengajuan pending ke detail. Riwayat baca-saja memakai catatan keputusan yang berelasi dengan penawaran yang masih dapat diakses admin.

Keputusan mengunci penawaran dan memeriksa ulang status serta versi pengajuan. Persetujuan memeriksa kelengkapan, media, serta dua persetujuan yang telah tercatat dan berlaku untuk nomor saat ini. Usulan ketersediaan diterapkan pada persetujuan. Permintaan revisi menyimpan alasan dan mempertahankan ketersediaan beserta usulannya. Catatan keputusan dan status disimpan dalam satu transaksi dengan constraint unik versi yang sudah ada. [Aturan bisnis](BUSINESS_RULES.md) · [Transaksi Laravel](https://laravel.com/docs/13.x/database#database-transactions)

Playwright CLI di port 8000 memeriksa A01–A03 pada 1440 dan 390 px dalam kedua tema. Pemeriksaan mencakup preview dan foto, pagination, pengurutan, pencarian, revisi, persetujuan, detail riwayat, serta akses tamu dan pemilik. Fixture hanya memakai MariaDB uji. Pada empat siklus hangat desktop, A01/A02/A03 masing-masing mencatat median klik–siap 173/231/188 ms dengan satu request navigasi per tujuan dan body HTML 93.481/195.582/85.796 byte. Sampel memakai fixture A03 yang berbeda dari audit b5d24a6. [Metode dan baseline V2](AUDIT_PERFORMANCE.md)

## A04 Modern Property Editor M5.8.4

Satu editor Livewire melayani `/admin/properti/tambah` dan `/admin/properti/{property}/edit`. Migrasi draft menjadikan kolom umum yang diperlukan nullable dan menambahkan CHECK kelengkapan kolom untuk status selain draft. Terapkan migrasi sebelum mencoba Simpan Draft. Rollback skema perlu menangani draft parsial terlebih dahulu karena kolom lama wajib terisi.

Publikasi langsung mengunci penawaran dan pemilik, mengecek ulang isian dan bukti izin, serta mencatat `admin_direct` tanpa mengubah versi pengajuan pemilik. Simpan Draft tersedia untuk penawaran baru, draft, dan penawaran terbit. Pending dan revisi dapat diterbitkan langsung setelah pemeriksaan lengkap. Pilih kecamatan dan desa/kelurahan sekaligus untuk menyimpan wilayah administratif.

Foto dikompresi menjadi WebP dengan GD pada disk privat. Dekoder membatasi sumber ke 24 megapiksel untuk membatasi penggunaan memori. Kegagalan transaksi membersihkan foto yang baru ditulis, dan berkas lama yang tidak lagi dirujuk dibersihkan setelah commit. Gunakan PHP dengan GD/WebP dan batas multipart yang menampung lima unggahan masing-masing 2 MB. [Desain A04](../DESIGN.md#a04--modern-property-editor-v20)

## A05 Pengelolaan Pemilik dan Akun M5.8.5

`/admin/pemilik` dan `/admin/pemilik/{owner}` memakai Gate admin dan Policies. A05 memakai aksi pembuatan identitas yang juga dipakai A04. Tambah identitas dan akun menyimpan keduanya dalam satu transaksi. Kolom `property_owners.email` opsional mendukung pemilik tanpa akun. Akun memakai email unik dari tabel `users`; pada profil yang terhubung, perubahan email login mencabut token dan sesi lama. Perubahan nomor WhatsApp memerlukan konfirmasi pemilik dan mencatat pencabutan izin nomor lama per penawaran. Status dan visibilitas penawaran tetap dihitung dengan scope yang sama.

Pembuatan akun mengirim tautan pengaturan kata sandi secara otomatis setelah transaksi selesai. Admin dapat mengirim ulang pemberitahuan atau tautan reset. Password Broker menyimpan token sekali pakai selama 60 menit dan membatasi pengiriman ulang sekali per menit. Penonaktifan dan reset mencabut sesi lama menggunakan `users.session_version`, termasuk saat penyimpanan sesi menggunakan file. Penonaktifan juga membatalkan token pengaturan kata sandi. [Password Broker Laravel](https://laravel.com/docs/13.x/passwords)

Atur `APP_URL` ke alamat yang dapat dijangkau penerima. Untuk pengiriman SMTP, isi `MAIL_MAILER=smtp`, `MAIL_SCHEME`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, dan alamat pengirim `MAIL_FROM_ADDRESS` sesuai penyedia pada `.env`. Lingkungan browser uji memakai `MAIL_MAILER=array`. Kegagalan transport SMTP memberi status gagal dan opsi kirim ulang setelah jeda, dengan akun tetap tersimpan. [Laravel Mail](https://laravel.com/docs/13.x/mail)

## A06 Pengelolaan Kategori dan Fasilitas M5.8.6

`/admin/master-data` memakai Gate admin dan Policy master data. Nama unik di masing-masing tabel dan ikon dipilih dari koleksi tetap. Perubahan status mempertahankan ID, seluruh relasi, serta publikasi yang sudah berlaku. Statistik total mencakup entri nonaktif sehingga data historis dapat ditemukan melalui filter.

A04 memeriksa kembali status pilihan di transaksi simpan. Kategori nonaktif yang sudah terhubung dapat tetap dipakai pada penawaran tersebut. Fasilitas nonaktif yang sudah terhubung tetap tersimpan ketika penawaran disunting. Katalog dan peta memakai pilihan aktif untuk filter, dengan label historis tetap tampil pada penawaran lama. Scope `active()` tersedia untuk form pemilik O02 ketika diimplementasikan.

Migrasi mengisi status aktif dan ikon untuk empat kategori serta delapan fasilitas bawaan berdasarkan nama yang ada. Empat fasilitas historis pada database pengembangan tetap nonaktif. `catalog_key` mengikat aset foto dan aturan kamar kategori bawaan, serta memungkinkan seeder menemukan entri yang sudah berganti nama tanpa membuat duplikat atau mengaktifkannya kembali.
