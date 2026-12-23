# Handoff Properti Sewaan Balangan

## M5.9.3 — Property Editor Pemilik O03 V1.1

V1.1 menambahkan Panduan Pengisian kontekstual untuk kelima tab O03. Panel melekat di kanan pada layout desktop 70:30 dan bisa dibuka atau ditutup di atas form seluler. [Desain V1.1](../DESIGN.md#o03-v11--panduan-pengisian)

### Riwayat O03 V1.0

O03 tersedia dari Tambah Penawaran dan Ubah di O01/O02. Editor lima tab berbagi validasi, upload privat, pengurutan foto, pemilih lokasi, dan transaksi penyimpanan dengan A04. Tampilan pemilik memakai satu kolom. Simpan Draf berlaku untuk penawaran baru atau draf. Untuk revisi dan perubahan penawaran terbit, isian hanya ditulis saat diajukan. [Desain O03](../DESIGN.md#o03--property-editor-pemilik-v10)

Identitas dan nomor WhatsApp diambil dari akun pemilik aktif. Simpan final mengunci penawaran, memeriksa kembali akses dan versi, mencatat persetujuan pemilik pada waktu server, menaikkan `submission_version`, dan memindahkan data ke pending dalam satu transaksi. Ketersediaan yang disetujui tetap tercatat sampai keputusan A03. Pengajuan pending dan revisi tidak lolos scope publik. Perubahan koordinat mencabut izin titik lama, sedangkan titik baru memerlukan persetujuan yang dicatat admin. Tidak ada migrasi atau dependency baru.

Playwright CLI memeriksa 1440 × 900 dan 390 × 844 pada Light Theme V2.0 dan Neutral Dark. Pembandingan dengan referensi merapikan susunan harga/periode dan toolbar desktop. Verifikasi browser mencakup validasi lintas tab, draf dan batal, unggah serta urut foto, pemilih lokasi, pending terkunci, penolakan akses silang, revisi admin, pengajuan ulang, publikasi, dan pemeriksaan ulang setelah perubahan penawaran terbit. A04 juga diperiksa. Browser memakai MariaDB uji, penyimpanan foto sementara, dan mailer array.

Regresi penuh lulus 61 tes dan 1.466 asersi, termasuk penolakan manipulasi identitas, penolakan nomor WhatsApp yang berubah sebelum pengajuan, dan penyembunyian foto sampai penawaran disetujui. Pint, lint PHP, kompilasi Blade, dan build Vite lulus. Fixture, penyimpanan foto uji, screenshot sementara, sesi browser, dan server uji dibersihkan.

## M5.9.2 — Kelola Penawaran Pemilik O02 V1.3

V1.3 mengganti tab dengan empat kartu statistik sebagai filter status. Filter lanjutan tetap menyediakan Draf dan memakai state yang sama dengan kartu. Perubahan status kembali ke halaman pertama dan mempertahankan filter lain. Tambah Penawaran tetap di kanan toolbar dan nonaktif hingga O03 tersedia. Tombol tersebut dan mode Grid/Tabel yang aktif memakai warna cokelat solid. [Desain V1.3](../DESIGN.md#o02-v13--kartu-sebagai-filter-status)

Playwright CLI memeriksa Grid dan Tabel di 1440 × 900 dan 390 × 844 dalam kedua tema, pilihan status dua arah, Draf, pagination, keadaan kosong, reset, serta persistensi tampilan. Regresi O01/O02, Policy, dan katalog publik lulus 16 tes dan 498 asersi. Build Vite, Pint, dan kompilasi Blade lulus. Fixture dan sesi browser sementara dibersihkan.

### Riwayat O02 V1.2

O02 tersedia di `/pemilik/properti` melalui sidebar pemilik dan Lihat Semua di O01. Empat statistik dan detail baca saja berbagi komponen dengan O01. Grid dan tabel memakai satu query berlingkup kepemilikan dengan foto utama privat, kategori, dan lokasi dimuat bersama. Daftar menyediakan tab status, pencarian dengan debounce, filter, pengurutan, dan pagination sembilan penawaran. Preferensi tampilan disimpan dalam sesi. Toolbar menempatkan Tambah Penawaran di kanan di bawah Perlu Revisi. Tambah, edit, dan usulan perubahan menunggu O03/O04. [Desain O02](../DESIGN.md#o02--kelola-penawaran-pemilik-v12)

Playwright CLI membandingkan Grid dan Tabel dengan referensi pada 1440 × 900 dan 390 × 844 dalam Light Theme V2.0 serta Neutral Dark. Iterasi merapikan kontras kolom pencarian dan ruang judul pada tabel seluler. Pengujian meliputi tab status, filter kategori, pencarian lokasi, urutan, pagination, keadaan tanpa hasil, persistensi tampilan, dan detail pengajuan terkunci. Pemilik lain tidak dapat melihat foto privat, admin mendapat 403 di O02, dan katalog hanya menampilkan penawaran uji yang lolos aturan publik.

Regresi penuh MariaDB uji lulus 59 tes dan 1.362 asersi. Build Vite, lint PHP, Pint, dan kompilasi Blade lulus. Fixture, sesi browser, server uji, dan screenshot sementara dibersihkan.

## M5.9.1 — Dashboard Pemilik O01 V2.1

Refinement lanjutan memakai banner arsitektur O01 beresolusi 2172 × 724 dalam WebP (142 KB). Panel bantuan mengikuti referensi headset, aksen gelombang, dan tombol dengan logo WhatsApp. Playwright memeriksa banner dan panel pada 1440 dan 390 px dalam kedua tema, termasuk nama dinamis dan tujuan WhatsApp.

Refinement O01 menambahkan banner arsitektur WebP, empat kartu statistik, ilustrasi keadaan kosong, dan panel bantuan dengan logo WhatsApp lokal. Label Ruang Kerja Pemilik dan tombol Tambah Penawaran tidak tampil. Layout pemilik tetap berbagi sidebar dan header admin. O02 terhubung, sedangkan tindakan yang memerlukan O03/O04 masih nonaktif. [Desain O01 V2.1](../DESIGN.md#o01-v21--refinement-dashboard-pemilik)

Playwright CLI membandingkan hasil dengan referensi pada 1440 × 900 dan 390 × 844 di Light Theme V2.0 maupun Neutral Dark. Iterasi merapikan header panel pada ponsel dan memperjelas tombol nonaktif. Pengujian memakai MariaDB uji dan mencakup statistik kosong dan terisi, revisi, detail, tautan WhatsApp dengan intersepsi, menu seluler, profil, logout, pengalihan tamu, dan penolakan akses silang admin/pemilik. Regresi penuh lulus 58 tes dan 1.338 asersi. Build Vite dan kompilasi Blade lulus.

Fixture sementara, sesi Playwright, server uji, dan screenshot pemeriksaan telah dibersihkan. Gambar referensi V2.1 tersimpan di dokumentasi.

### Riwayat O01 V1.0

Pemilik aktif yang terhubung ke identitas pemilik diarahkan ke `/pemilik/dashboard` setelah login biasa. O01 menampilkan statistik publikasi dan tiga penawaran terbaru dari kepemilikan akun, dengan akses foto privat melalui policy. Dipublikasikan menghitung status publikasi, termasuk penawaran tersewa. Detail dan catatan revisi untuk pengajuan terkini tersedia dalam dialog baca-saja. Aksi menuju modul lanjutan tampil nonaktif. Kontak admin mengikuti `ADMIN_WHATSAPP_NUMBER`. [Desain O01](../DESIGN.md#o01--dashboard-pemilik-v10)

Playwright CLI pada port 8000 memeriksa O01 di 1440 × 900 dan 390 × 844 dalam Light Mode dan Neutral Dark. Pengujian mencakup statistik, tabel dan foto, akses revisi, menu, profil, tema, logout, keadaan kosong, dan larangan akses lintas akun. Regresi browser A01–A03 dan P01/P02/P03/P05 lulus. O01 tidak memuat Chart.js atau modul peta. Navigasi A03 mencatat peringatan preload CSS. Fixture, sesi browser, dan artefak sementara dibersihkan.

PHPUnit lulus 58 tes dan 1.338 asersi pada MariaDB uji. Pint, lint PHP/JavaScript, kompilasi Blade, dan build Vite lulus.

Gunakan `40afeb9` sebagai acuan finalisasi O01. Implementasi ada di `072657f`. O02–O04 masih menunggu tugas berikutnya.

Finalisasi mengulang buka langsung A03 dan navigasi A02 → A03 di Chromium. Saat navigasi, Livewire memasang kembali dua tag preload yang dihasilkan Vite sambil memakai ulang dua stylesheet aktif. Chromium mencatat dua peringatan preload pada navigasi tersebut dan nol request CSS tambahan. Buka langsung A03 tidak memunculkan peringatan pada sampel ini. Strategi aset dipertahankan. Regresi terfokus untuk aset Vite, pemeriksaan admin, dan O01 lulus 7 tes dengan 124 asersi. Sesi browser ditutup dan fixture dibersihkan.

## Baseline terkunci Admin Workspace V1.0

Tag lokal `admin-workspace-v1.0` menunjuk ke `c92961d`, baseline historis admin sebelum O01. Tag ini mencakup audit `8bb893b` dan commit dropdown Kecamatan `23e00a2`. Saat baseline admin ditetapkan, working tree bersih dan commit serta tag masih lokal.

Verifikasi baseline admin pada MariaDB uji lulus 56 tes PHPUnit dan 1.278 asersi. Pint, lint PHP dan JavaScript, serta build Vite lulus. Playwright CLI port 8000 memeriksa dropdown Kecamatan di 1536 × 780 dan 390 × 720 dalam kedua tema, termasuk pencarian, Enter, penerapan filter, Reset, dan Escape.

Empat skrip pengukuran dan dua salinan HTML demo dibersihkan. Tujuh skrip regresi Playwright dipertahankan. Sesi browser ditutup, fixture uji dibersihkan, dan aturan pengabaian artefak terverifikasi dengan `git check-ignore`. [Rincian audit akhir](AUDIT_ADMIN_FINAL.md#penguncian-admin-workspace-v10)

## M5.8.8 — Audit akhir admin dan autentikasi

[Audit akhir](AUDIT_ADMIN_FINAL.md) mencatat perbandingan lokal dengan `d178986`, pemisahan aset Vite, penggunaan ulang komponen Blade, pemeriksaan izin dan foto, serta optimasi query. CSS dan JS turun 70.714 byte per halaman admin yang diukur dan 74.763 byte di S01. Daftar pemilik memakai 4 query dari sebelumnya 7. P01 dan detail A05 masing-masing mencatat satu request tambahan. Skema dan aturan bisnis tetap.

Playwright CLI port 8000 memeriksa A01–A06, S01 dan P01–P06 di 1440 dan 390 px dalam kedua tema. Lima putaran A01–A02 menunjukkan jumlah listener stabil. PHPUnit lulus 56 tes dengan 1.278 asersi. Pint, lint PHP dan JS, kompilasi Blade, build Vite serta audit Composer dan npm lulus. Sesi browser ditutup dan data uji dibersihkan.

## S01 — Modern Architectural Login V2.1

`/login` dan halaman pengaturan/reset kata sandi pemilik berbagi layout S01. Desktop menampilkan formulir dan foto properti dari aset yang diberikan. Seluler menampilkan formulir penuh. Logo resmi disalin dari portal Pemkab Balangan karena belum tersedia di repo. Tema tersimpan bersama halaman publik dan admin, dan tombol mata bekerja lewat keyboard. [Desain S01](../DESIGN.md#s01--modern-architectural-login-v21)

Playwright CLI pada port 8000 memeriksa login dan pengaturan kata sandi pada 1440 dan 390 px dalam kedua tema, termasuk fokus, validasi, dan visibilitas kata sandi. Pada MariaDB uji, alur login admin/pemilik, logout, penolakan akun nonaktif dan akses silang, CSRF 419, pembatasan login 429, registrasi 404, reset kata sandi, serta penolakan token terpakai dan kata sandi lama terverifikasi. PHPUnit lulus 55 tes dengan 1.266 asersi. Pint, lint JavaScript, kompilasi Blade, dan build Vite lulus.

## Penyesuaian dropdown Kecamatan di Kelola Penawaran

Di atas baseline `ea448a8`, filter Kecamatan di `/admin/properti` mengutamakan posisi di bawah pemicu saat tersedia sedikitnya 144 px atau seluruh daftar yang lebih pendek dapat muat. Daftar bergulir di dalam panel. Jika ruang bawah kurang dan ruang atas lebih besar, panel membuka ke atas. Opsi ini hanya dipakai oleh filter Kecamatan di Kelola Penawaran.

Playwright CLI port 8000 memverifikasi posisi di bawah pemicu pada 1536 × 780 dan 390 × 720 px dalam Light Mode dan Neutral Dark. Keempat kombinasi lulus pencarian, pemilihan dengan Enter, penerapan filter, Reset, dan penutupan dengan Escape. Fixture admin uji dibersihkan dan sesi browser ditutup.

## Global Form & Dropdown Refinement V2.1

[DESIGN.md](../DESIGN.md#global-form--dropdown-refinement-v21) mencatat satu ring fokus pada kontainer input, nama aksesibel untuk input admin, dan pola menu bersama untuk A01–A06. Pilihan admin memakai select native untuk `wire:model` dan panel Popover untuk pilihan yang terlihat. Choices P01 dipertahankan sebagai acuan visual dan perilaku. Pencarian pemilik serta wilayah berjalan lokal, dan perubahan kecamatan tetap menyegarkan opsi desa melalui Livewire.

Playwright port 8000 memeriksa A01–A06 dan P01–P06 pada 1440/390 px di Light Mode dan Neutral Dark. Pengujian mencakup lebar panel, buka ke bawah, fallback ke atas, gulir daftar, klik ulang, klik luar, Escape, pilihan keyboard, filter, reset desa, pemilik yang ditambah lewat modal, dan satu fetch A01 → A02 per kombinasi. Pemeriksaan tepi mencakup 18 pengukuran fokus di editor dan modal serta menu yang tetap dapat diklik di luar kontainer gulir.

Regresi PHPUnit terkait lulus 37 tes dengan 904 asersi. Pint, lint JavaScript, kompilasi Blade, dan build Vite lulus. Fixture MariaDB uji telah dibersihkan dan sesi browser ditutup.

## Global Light Theme Refinement V2.0

[DESIGN.md](../DESIGN.md#global-light-theme-refinement-v20) mencatat palet Light Mode bersama, termasuk border kontrol terpisah dari border struktural. Admin memakai sidebar aktif cokelat dengan teks dan ikon putih, tint semantik untuk statistik, serta grid, legenda, dan tooltip diagram yang mengikuti tema. P01–P06 memakai permukaan dan kontrol baru sambil mempertahankan foto dan footer cokelat. Tab A05/A06 mempunyai ID nyata yang dirujuk oleh panelnya. Teks subjudul diagram A01 sudah dikoreksi.

Playwright pada port 8000 memeriksa 12 rute A01–A06 dan P01–P06 pada 1440/390 px di kedua tema. Latar, teks, border, bayangan, dan radius Neutral Dark pada komponen sampel cocok dengan baseline `0126a02`. Kontras Light Mode yang diukur mencakup teks sekunder terhadap latar utama 4,70:1, teks/ikon sidebar aktif 6,55:1, dan border kontrol terhadap kartu 4,33:1. Pemeriksaan mencakup empat diagram, tooltip, tabel, pagination, tab keyboard, modal, fokus form, filter HTTP 422, serta satu fetch pada perpindahan A01 → A02.

Regresi PHPUnit terkait lulus 36 tes dengan 896 asersi. Pint, lint JavaScript, kompilasi Blade, dan build Vite lulus. Detektor gaya menandai Plus Jakarta Sans, yang dipertahankan sebagai tipografi baseline. Fixture dan sesi browser sudah dibersihkan.

## M5.8.7 — Audit akhir admin

[Audit admin](AUDIT_ADMIN.md) merangkum A01–A06 dan integrasi P01–P06. Patch dependensi meningkatkan Laravel ke 13.48.0 dan Fortify ke 1.45.0 tanpa paket baru. Limiter login sekarang memakai kunci Fortify. Composer dan npm melaporkan nol advisory setelah pembaruan, dan build Vite berjalan tanpa peringatan Fontaine.

Playwright CLI memeriksa 14 rute pada 1440 dan 390 px dalam kedua tema di port 8000. Perpindahan A01 ke A02 menghasilkan satu fetch per kombinasi. Target A06 menolak akun pemilik dan P02 menolak filter master data nonaktif dengan HTTP 422. Jumlah query tetap pada sampel dua dan delapan penawaran. Fixture browser telah dibersihkan dan sesi ditutup. SMTP nyata menunggu integrasi akhir.

PHPUnit penuh lulus 55 tes dengan 1.266 asersi. Pint, lint PHP/JavaScript, kompilasi Blade, dan build lulus.

## M5.8.6 — A06 Pengelolaan Kategori dan Fasilitas V2.0

`/admin/master-data` memakai dua statistik dan tab kategori serta fasilitas. Admin dapat mencari, memfilter, menambah, mengedit nama dan ikon, serta mengubah status dengan konfirmasi. Filter publik dan pilihan baru memakai entri aktif. Relasi lama tetap tersimpan dan status publikasi penawaran tetap ditentukan oleh aturan sebelumnya. Aturan kamar dan foto kategori bawaan mengikuti identitas tetap ketika nama diubah. [Desain A06](../DESIGN.md#a06--pengelolaan-kategori-dan-fasilitas-v20) · [Implementasi](IMPLEMENTATION_PLAN.md#a06-pengelolaan-kategori-dan-fasilitas-m586)

Migrasi A06 berstatus **Ran** pada batch 6 di `properti_balangan`. Backup pra-migrasi tersimpan di `%LOCALAPPDATA%/Properti_Balangan/DatabaseBackups`. Data lama pada 14 tabel dan 13 foreign key cocok. Empat kategori dan delapan fasilitas aktif memakai ID asal, empat fasilitas historis tetap nonaktif, dan akun migrasi dikunci kembali (4151). Hak akun aplikasi tetap DML.

Playwright CLI port 8000 memeriksa A06 pada 1440 dan 390 px dalam tema terang serta Neutral Dark, termasuk modal, validasi nama, ikon, perubahan status, dan akses tamu serta pemilik. Perpindahan admin yang diuji memakai satu fetch per tujuan. Smoke test mencakup A01–A05 dan P01–P06, termasuk P03 yang tetap tampil saat kategori dan fasilitasnya nonaktif. Tile eksternal diintersepsi. Fixture browser dibersihkan dan sesi ditutup.

Verifikasi akhir Playwright CLI di port 8106 memakai MariaDB uji. Checklist A03 menampilkan **Lengkap** untuk Rumah yang berganti nama menjadi Hunian dengan isian kamar pada 1440 px, serta **Belum lengkap** untuk Tanah yang berganti nama menjadi Lahan dengan isian kamar pada 390 px. Setelah Hunian dinonaktifkan melalui A06, URL filter katalog mengembalikan HTTP 422. Pilihan kategori dibaca ulang dari database agar validasi mengikuti status terkini. Fixture akhir dibersihkan dan sesi ditutup.

Regresi penuh awal meluluskan 54 dari 55 tes. Satu kegagalan berasal dari pilihan filter kategori yang masih tersimpan setelah perubahan status. Setelah perbaikan, 16 tes terkait A03, A06, katalog, dan navigasi publik lulus dengan 365 asersi. Pint, lint PHP dan JavaScript, kompilasi Blade, serta build Vite lulus. Vite melaporkan peringatan dependensi opsional `fontaine`.

## M5.8.5 — A05 Pengelolaan Pemilik dan Akun V2.1

Admin dapat mencari dan membuka detail pemilik, mengedit kontak, membuat akun untuk identitas baru atau lama, mengaktifkan atau menonaktifkan akun, dan mengirim tautan pengaturan kata sandi. Form A05 memakai aksi pembuatan identitas yang sama dengan A04. Perubahan WhatsApp yang dikonfirmasi pemilik mencabut persetujuan nomor lama per penawaran. Penonaktifan dan reset mencabut sesi lama tanpa mengubah status penawaran. [Desain A05](../DESIGN.md#a05--pengelolaan-pemilik-dan-akun-v21) · [Konfigurasi SMTP](IMPLEMENTATION_PLAN.md#a05-pengelolaan-pemilik-dan-akun-m585)

Migrasi A05 berstatus **Ran** pada batch 5 di `properti_balangan`. Backup SQL pra-migrasi berada di `%LOCALAPPDATA%/Properti_Balangan/DatabaseBackups`. Data lama pada 14 tabel cocok, hak aplikasi tetap DML, dan akun migrasi dikunci kembali (4151). Pengujian Laravel memakai Mail::fake dan simulasi kegagalan transport. SMTP nyata belum diuji.

Playwright CLI port 8000 memeriksa A05 pada 1440 dan 390 px dalam tema terang serta Neutral Dark. Pengujian mencakup pagination, filter, validasi modal, tambah pemilik beserta akun, buat akun untuk pemilik lama, edit WhatsApp, aksi email, pengaturan kata sandi, serta penolakan sesi lama setelah akun diaktifkan kembali. Regresi browser mencakup A01–A04 di database uji, penolakan akses A05 untuk tamu dan pemilik, serta halaman publik di database pengembangan. Tile eksternal diintersepsi. [Rencana tes](TEST_PLAN.md)

PHPUnit lulus 52 tes dan 1.148 asersi. Pint, lint PHP, kompilasi Blade, dan build Vite lulus. Fixture dan sesi browser ditutup setelah verifikasi.

## Status aplikasi per 21 Desember 2026

Baseline sebelum A05 adalah `b556719` (verifikasi migrasi lokal A04). Alur review A03 berasal dari `d69f96d`, penyelarasan visual A03 dari `e728324`, dan editor A04 dari `a819781`.

### M5.8.4 — A04 Modern Property Editor V2.0

Tambah Penawaran dan Edit di A02 membuka satu editor lima tab. Foto diunggah ke penyimpanan privat, dikompresi, dan dapat diurutkan. Draft parsial disimpan tanpa mengisi data fiktif. Publikasi langsung mencatat persetujuan aktual dan keputusan `admin_direct`. Riwayat A03 tetap dapat dibuka jika penawaran terbit kemudian disimpan sebagai draft parsial. [Desain A04](../DESIGN.md#a04--modern-property-editor-v20) · [Implementasi](IMPLEMENTATION_PLAN.md#a04-modern-property-editor-m584)

Migrasi `2026_12_21_000001_allow_incomplete_property_drafts` berstatus **Ran** pada batch 4 di `properti_balangan`. Delapan kolom penawaran menerima `NULL` agar draft parsial dapat disimpan. Constraint `properties_non_draft_fields_check` mewajibkan pemilik, kategori, desa, judul, deskripsi, alamat, harga, dan periode pada semua status selain draft. Sebelum migrasi, database berisi satu akun, data master, dan nol penawaran. Jumlah baris dan checksum 17 tabel data serta definisi 13 foreign key cocok sebelum dan sesudah migrasi.

Backup SQL pra-migrasi dibuat dan diperiksa di `%LOCALAPPDATA%/Properti_Balangan/DatabaseBackups` di luar repo. Akun migrasi M5.4.3 dikunci kembali dan koneksi baru ditolak dengan MariaDB 4151. Akun aplikasi tetap memiliki `SELECT`, `INSERT`, `UPDATE`, dan `DELETE` pada database pengembangan.

Verifikasi setelah migrasi memakai Playwright CLI pada port 8000. Database pengembangan melayani navigasi admin A01–A04, perpindahan tab A04 pada 390 px, validasi publikasi, dan pengalihan tamu ke login. P01/P02/P04/P05/P06 merespons 200 dan P03 untuk ID yang tidak ada merespons 404. Database uji terisolasi melayani simpan draft parsial, buka kembali lewat Edit, dan penolakan akses publik ke draft (404). Fixture uji dan sesi browser dibersihkan. PHPUnit kembali lulus 48 tes dan 1.066 asersi.

Playwright CLI di port 8000 memeriksa 1440 dan 390 px pada Light Mode serta Neutral Dark. Alur browser mencakup draft, edit A02, validasi tab, pemilik, koordinat, foto, publikasi, riwayat A03, visibilitas publik, dan pembatasan akses. Peta A04 baru dimuat saat tab Lokasi dibuka. P06 tetap memuat batas wilayah lokal, dengan tile OSM diintersepsi selama tes. Keempat siklus A01/A02/A03 memakai satu request navigasi per tujuan dengan median 285/320/289 ms pada fixture A04. Sampel memakai data yang berbeda dari audit sebelumnya.

PHPUnit lulus 48 tes dengan 1.066 asersi. Pint, lint PHP/JavaScript, kompilasi Blade, dan build Vite lulus. Fixture browser dan server sementara telah dibersihkan.

### M5.8.3 — Pemeriksaan Penawaran A03 V2.3

A03 V2.3 memakai komponen dan token A02 untuk kartu navigasi, filter, daftar, pagination, dan keadaan kosong. Preview, panel detail, dan modal keputusan memakai palet admin. Alur pemeriksaan V2.2 tetap tersedia melalui antrean dan riwayat. [Baseline visual A03 V2.3](../DESIGN.md#a03-v23--konsistensi-visual-dengan-a02)

Playwright CLI membandingkan A02 dan A03 pada port 8000 di 1440 dan 390 px dalam Light Mode serta Neutral Dark Mode dengan fixture MariaDB uji. Regresi meliputi navigasi keyboard, filter, pagination, hasil kosong, galeri, validasi keputusan, persetujuan, revisi, dan riwayat baca saja. Foto preview tetap dimuat saat dibuka, dan navigasi ke riwayat memakai satu request per perpindahan. Latensi tidak diukur ulang.

## Riwayat per 9 Desember 2026

Commit aplikasi terbaru adalah `70023e1` (`fix(admin): enable A02 sidebar navigation`). Admin masuk ke Dashboard A01 (`/admin/dashboard`) dan dapat membuka Kelola Penawaran A02 (`/admin/properti`) melalui sidebar bersama V2.3. Kedua tautan memakai `wire:navigate` dan menandai halaman aktif berdasarkan named route. Pilihan sidebar ringkas bertahan dan drawer seluler menutup saat berpindah halaman. Grafik A01 diinisialisasi ketika dashboard dibuka dari A02 dan dilepas saat meninggalkannya.

Regresi navigasi lulus di Playwright pada 1440 dan 390 px dalam kedua tema. PHPUnit terfokus lulus 6 tes dan 105 asersi. Pint, lint JavaScript, dan build Vite lulus. Regresi penuh A02 sebelumnya lulus 41 tes dan 864 asersi. Tambah dan Edit menunggu A04, sedangkan Periksa menunggu A03.

## Status per 6 Desember 2026

Baseline publik M5.7.10 tercatat pada commit `3ae362a` (`perf(public): navigate without rebuilding the page runtime`). Halaman publik yang tersedia mencakup Beranda (`/`), Katalog (`/katalog`), Detail Properti (`/katalog/{id}`), Tentang Kami (`/tentang-kami`), Panduan (`/panduan`), dan Wilayah (`/wilayah`). P01 mengambil maksimal enam penawaran terbaru dari `visibleToPublic()`, menyediakan filter kartu, dan membuka P03. Form pencarian meneruskan kata kunci, kategori, kecamatan, dan periode ke P02. P01/P02/P03/P06, foto, dan kontak memakai aturan visibilitas bersama. Fixture demo hanya publik pada `APP_ENV=local`. [Baseline P01–P06](../DESIGN.md)

Quality gate lokal terakhir **PASS** dengan 35 tes PHPUnit/759 asersi. Navigasi internal publik memakai `wire:navigate`. Median klik sampai kontrol siap pada pembanding lokal setara turun dari 332 menjadi 169 ms, sekitar 49,1%. Detail metode, hasil, dan batas pengukuran tercatat di [audit publik](AUDIT_PUBLIC.md).

Database lokal telah dibersihkan melalui `demo:cleanup` pada M5.7.9. Dua belas penawaran, tiga pemilik, dua belas foto, dua belas review, relasi fasilitas dummy, dan file demo terhapus. Fingerprint admin, master data, schema, dan data asli cocok dengan kondisi sebelum cleanup. Data lokal saat pemeriksaan tidak mempunyai penawaran. Fixture testing tetap tersedia di source dan dijalankan pada DB uji terisolasi.

Layout publik berbagi komponen `x-public.header` dan `x-public.footer` dengan satu daftar navigasi. Footer membentang hingga dasar halaman, memakai branding dan container navbar, serta menyediakan tautan kategori ke katalog. Header mempertahankan menu aktif, preferensi tema, menu seluler, dan Mulai Cari. Slot head memuat aset peta P06. Admin dan pemilik membuka `/login` secara langsung.

P03/P06 memakai Leaflet dengan OSM dan MapTiler Satellite. Preview P03 memerlukan koordinat serta persetujuan yang berlaku. Demo lokal berizin diberi label **Lokasi Ilustrasi**. Key MapTiler dan nomor WhatsApp admin dibaca dari env lokal. Satelit nyata telah diuji dengan tile HTTP 200, sedangkan fallback OSM diuji melalui simulasi HTTP 429.

[Audit M5.6](IMPLEMENTATION_PLAN.md#audit-final-fondasi-m56) mengonfirmasi gerbang M4, isolasi database, RBAC, model, relasi, Policies, dan `admin:create`. Pengguna sudah memverifikasi login admin pengembangan.

### Riwayat tahap

| Tahap | Hasil | Commit |
|---|---|---|
| M3.1–M3.3 | Audit lingkungan dan dokumentasi. Sinkronisasi keputusan stack, alur desain memakai gambar referensi dan DESIGN.md, serta kewajiban review untuk semua perubahan penawaran pemilik. Git diinisialisasi dan baseline dokumen serta skill proyek dicatat. | `ed8fff0` |
| M4.1 | Scaffold Laravel 13 tanpa starter kit diintegrasikan setelah menjaga baseline proyek. | `51c6c03` |
| M4.2 | Livewire 4, maryUI 2, Tailwind CSS 4 dan daisyUI 5 terintegrasi dengan Vite bawaan. Alpine dimuat dari Livewire. | `20edb8f` |
| M4.3 | MariaDB `utf8mb4` disiapkan untuk database pengembangan dan pengujian dengan akun serta hak akses terpisah. | `150838c` |
| M4.4 | Build, regresi PHPUnit, penolakan akses silang, dan interaksi maryUI/Livewire di desktop serta mobile terverifikasi. | Verifikasi atas `150838c` |
| M4.5 | Fortify menangani login dan logout sesi, CSRF, serta pembatasan lima percobaan per menit per email dan IP. Registrasi publik tertutup di UI dan backend. | `03950f4` |
| M4.6 | Audit fondasi diulang dan hasilnya dicatat di roadmap. | `6439df4` |
| M5.2 | Keputusan A01–A06, ERD, rancangan akses, rencana tes, dan skill proyek diselaraskan. | `58c6d96` |
| M5.3 | Review ERD dan sumber resmi wilayah. Status Wonorejo dan Sumber Rejeki perlu dipastikan sebelum seed. | Audit baca-saja |
| M5.4.1 | Migrasi memperluas `users` dan menambah sembilan tabel domain, termasuk `villages.is_active`. | `01aff23` |
| M5.4.2 | Seeder idempotent mencakup 8 kecamatan, 157 desa/kelurahan, 4 kategori, serta 6 fasilitas. Wonorejo sementara nonaktif. | `f04c19f` |
| M5.4.3 | Migrasi dan seeder pengembangan lulus. Koneksi Laravel mengonfirmasi 18 tabel, 13 FK, dan data master. | `e0fbf57` |
| M5.5.1 | Fortify menolak akun nonaktif. Gate membatasi akses admin/pemilik dan middleware mengakhiri sesi lama akun nonaktif pada permintaan berikutnya. | `4974043` |
| M5.5.2 | Model, relasi, dan Policies minimum tersedia. | `be6306f` |
| M5.5.3 | Perintah interaktif `admin:create` tersedia dengan aturan bersama minimum 6 karakter. | `96024ec`, `6b191a8` |
| M5.6 | Gerbang M4 diaudit ulang dengan regresi MariaDB, Playwright, dan pemeriksaan isolasi. | [Bukti audit](IMPLEMENTATION_PLAN.md#audit-final-fondasi-m56) |
| M5.7.2 | Beranda P01 berbasis referensi dengan enam kartu ilustrasi dan komposisi responsif. | `adb0c79` |
| P01 V1.1–V1.2 | Choices satu pilihan, toggle kategori, preferensi tema persisten, dan Neutral Dark dengan Brown Accent. | `18a9c35`, `99b9fe9` |
| M5.7.3 | P02 dengan lokasi bertingkat, filter fasilitas dan harga, pengurutan per periode, pagination sembilan penawaran, detail dasar, foto privat, dan pengalihan WhatsApp. | `48b6a12` |
| M5.7.4 | P03 detail properti responsif dengan breadcrumb/filter kembali, galeri hingga lima foto, modal, detail penawaran, pemilik, dan WhatsApp. | `8721a23` |
| M5.7.5 | P04 Tentang Kami berdasarkan referensi; kategori dan delapan kecamatan menuju filter katalog. | Implementasi lokal |
| M5.7.6 | P05 Panduan pencarian/pengajuan, ketentuan, FAQ satu kolom, dan CTA katalog. Kontak admin dari `ADMIN_WHATSAPP_NUMBER`; tanpa nomor valid, tombol menampilkan fallback. | Implementasi lokal |
| P05 V1.1 | Dua kartu jalur pengajuan informatif, empat langkah vertikal, lima ketentuan dengan judul dan ikon, serta tombol pil Mulai Cari Properti. CTA login dihapus dari Panduan, navbar publik, dan menu seluler. Rute Fortify `GET /login` dan `POST /login` tetap aktif. | `29b1cfe` |
| M5.7.7A–B dan P01 V1.3 | Peta Leaflet dengan GeoJSON BIG, marker berizin, filter, ringkasan, dan drawer. Preview port 8000 memakai aset build secara default. Choices Beranda mendukung ketukan ulang, dan Cari serta Lihat Semua Properti berbagi form katalog. | `c2f5a64` |
| Refinement P02 | Hero ilustrasi kategori, pencarian dan dropdown lokasi, serta input rentang harga dengan petunjuk periode dan validasi di dekat field. | `8ab643f` |
| P03 V1.2 dan pengurutan P02 | Breadcrumb Katalog › Detail Properti mempertahankan filter. Spesifikasi kamar opsional tampil di P01/P02/P03/P06. Dropdown Urutkan menawarkan Terbaru, Harga Terendah, dan Harga Tertinggi. Urutan harga memerlukan periode dan kembali ke halaman pertama. | `65a2c1c` |
| Layout publik dan footer | Ekstraksi header/footer, lima tautan navigasi, empat filter kategori, tema terang/Neutral Dark, serta footer lebar penuh dengan copyright rata kiri. | `07bc292`, `2c49525` |
| P02/P04 hero dan P05 refinement | Hero P02/P04 memakai aset panorama lokal, P04 tanpa breadcrumb, manfaat dirapikan. P05 memakai logo WhatsApp sesuai tema dan FAQ sesuai aturan bisnis. | `268d029`, `8949c36`, `05b88be` |
| M5.7.7C | Hero wilayah dari GeoJSON lokal, bounds kabupaten, legenda, Lokasi Saya dengan akurasi, satelit MapTiler P03/P06 dan fallback OSM. | `9405d96` |
| Refinement P03/P06 | Preview demo berizin hanya di lokal, label Lokasi Ilustrasi, dan zoom fullscreen dengan pemulihan scroll halaman. | `88e9b4c` |
| M5.7.8 | Enam listing publik terbaru P01, isolasi demo, pengaman seed/cleanup, admin WhatsApp dari env, daftar kategori bersama, dan perbaikan race batas desa. | `1bc1b36` |
| M5.7.9 | Cleanup demo lokal terverifikasi dan pengurangan preload font redundan. Transfer font pertama turun dari 126.888 menjadi 64.932 byte. | `a290b4a` |
| M5.7.10 | Navigasi internal memakai Livewire, lifecycle Leaflet/Alpine dibersihkan, dan listener Choices sekali jalan. Median klik sampai siap 332 menjadi 169 ms. | `3ae362a` |

### Lingkungan dan bukti verifikasi

- Workspace `D:/Projects/Properti_Balangan`, branch `main`. Stack terverifikasi memakai PHP 8.5.12, Laravel 13.45.0, Livewire 4.4.11, maryUI 2.9.11, Fortify 1.44.0, Tailwind CSS 4.3.5, daisyUI 5.8.3, Vite 8.4.1, dan MariaDB 10.11.16.
- MariaDB XAMPP di `127.0.0.1:3306`. Akun aplikasi hanya punya hak baca/tulis data di `properti_balangan`. Akun uji punya hak baca/tulis dan DDL yang diperlukan di `properti_balangan_test`. Akses silang ditolak. Kredensial lokal ada di `.env` dan `.env.testing` dengan ACL Windows, dan keduanya diabaikan Git. Contoh konfigurasi ada di [template aplikasi](../.env.example) dan [template uji](../.env.testing.example).
- M4.6 meluluskan validasi Composer, audit dependensi Composer/npm, build Vite, lint, Pint, lima tes PHPUnit (50 asersi), dan satu uji isolasi tambahan (5 asersi). Build menampilkan peringatan fallback font `fontaine` opsional.
- Pada M4.6, Playwright CLI 0.1.22 di Chrome desktop dan mobile memverifikasi login/logout, CSRF (419), rate limiting (429), registrasi (404), dan pembaruan Livewire (200). Console bersih, Alpine diinisialisasi sekali pada halaman smoke test, serta fixture dan sesi browser dibersihkan.
- Pada M5.4.1, PHPUnit lulus 8 tes dan 179 asersi, termasuk CHECK, UNIQUE, 13 FK dan indeks pendukung. Rollback dan penerapan ulang seluruh sepuluh migrasi terverifikasi hanya di `properti_balangan_test`. Lint PHP dan Pint lulus. [Bukti verifikasi skema](IMPLEMENTATION_PLAN.md#verifikasi-m541).
- Pada M5.4.2, tes seeder lulus 25 asersi di `properti_balangan_test`, mencakup jumlah, integritas relasi, dan dua eksekusi dengan hasil baris yang sama. Seeder bawaan hanya mengisi tabel referensi. [Verifikasi data master](IMPLEMENTATION_PLAN.md#seeder-data-master-m542).
- Pada M5.4.3, `properti_balangan_migration@127.0.0.1` menjalankan migrasi dan seed dengan hak terbatas pada database pengembangan. Akun migrasi terkunci setelah penerapan. Koneksi Laravel terverifikasi dengan akun aplikasi rutin. Tabel akun dan data bisnis kosong. [Verifikasi pengembangan](IMPLEMENTATION_PLAN.md#penerapan-database-pengembangan-m543).
- Pada M5.5.1, PHPUnit lulus 12 tes dan 268 asersi di `properti_balangan_test`, termasuk akses silang, pemeriksaan role ulang pada Livewire, dan invalidasi sesi serta token CSRF setelah akun dinonaktifkan. Playwright CLI memverifikasi login/logout admin di desktop, login pemilik di mobile, serta penolakan sesi lama dan login ulang setelah akun pemilik dinonaktifkan. Console bersih dan fixture uji dibersihkan. [Verifikasi autentikasi dan akses](IMPLEMENTATION_PLAN.md#fondasi-rbac-dan-akun-aktif-m551).
- Pada M5.7.3, build Vite, lint, Pint, dan PHPUnit lulus dengan 25 tes dan 598 asersi di `properti_balangan_test`. Playwright memverifikasi kedua tema di desktop 1536 px dan seluler 390 px, grid dua kolom di tablet 810 px, serta filter, pagination, foto, detail, dan perpindahan dari P01. Penawaran uji dibersihkan setelah pemeriksaan. [Baseline dan verifikasi P02](../DESIGN.md#p02--katalog-properti).
- Pada M5.7.4, seluruh PHPUnit lulus 25 tes/608 asersi, termasuk `PublicCatalogTest` 3 tes/100 asersi; build Vite dan Pint juga lulus. Playwright memeriksa P03 pada desktop 1536 px dan seluler 390 px dalam tema terang/Neutral Dark, lima thumbnail, pergantian foto, modal keyboard, breadcrumb dengan filter, tautan WhatsApp, dan tidak ada tombol Keluar. Fixture hanya menggunakan database uji. Tujuan akhir WhatsApp mengarah ke nomor pemilik yang disetujui; error console tersisa berasal dari manifest/handler eksternal WhatsApp di browser uji. [Baseline P03](../DESIGN.md#p03--detail-properti).
- Pada M5.7.5, Playwright memeriksa P04 pada desktop 1280 px dan seluler 390 px dalam tema terang/gelap. CSS Vite serta foto hero dan Tugu termuat; delapan kecamatan dan empat kategori mengarah ke query filter katalog. Menu seluler, CTA pencarian, dan P01–P03 lulus smoke check tanpa overflow.
- Pada M5.7.6, build Vite, kompilasi Blade, dan rute `/panduan` berhasil. Playwright memeriksa desktop 1280 px dan seluler 390 px pada kedua tema, aset lokal, FAQ satu kolom dengan jawaban tepat setelah pertanyaan, CTA katalog, fallback WhatsApp admin, menu seluler, serta P01–P04. Tidak ada overflow atau error console. `ADMIN_WHATSAPP_NUMBER` belum dikonfigurasi di lingkungan lokal, sehingga tombol admin tampil nonaktif; jalur akun pemilik tetap tersedia.
- Pada P05 V1.1, build Vite dan kompilasi Blade lulus. PHPUnit lulus 25 tes dan 608 asersi di `properti_balangan_test`. Playwright CLI memeriksa desktop 1280 px dan seluler 390 px dalam tema terang dan Neutral Dark tanpa overflow horizontal. FAQ, menu seluler, fokus dan navigasi CTA katalog lewat keyboard, serta formulir login melalui URL langsung terverifikasi. Tombol WhatsApp diuji dalam keadaan nonaktif dan dengan nomor uji yang membuka tab baru melalui intersepsi lokal. Sesi browser dan server uji ditutup. [Baseline P05](../DESIGN.md#p05--panduan)
- Seeder pengembangan menambah enam fasilitas sehingga delapan pilihan final tersedia. Empat entri historis dan relasinya tetap tersimpan. P02 memakai satu scope untuk katalog, detail, foto, dan WhatsApp yang memeriksa status terbit dan tersedia, soft delete, serta persetujuan publikasi dan kontak yang masih berlaku. [Rincian P02](IMPLEMENTATION_PLAN.md#p02-katalog-publik-m573) · [Aturan bisnis](BUSINESS_RULES.md).
- Dua migrasi terbaru, untuk koordinat/izin lokasi dan jumlah kamar, berstatus **Ran** pada DB lokal. Keduanya diuji dengan rollback di DB uji sebelum penerapan lokal. `TemporaryDemoSeeder` tersedia untuk review lokal, sementara fixture hasil seed sudah dibersihkan pada M5.7.9. Seed/cleanup memerlukan lingkungan lokal dan koneksi DB loopback. Regresi lifecycle fixture dilakukan di DB uji. [Data geospasial](GEO_P06.md)
- Pada refactor layout sebelum M5.7.8, verifikasi mencatat 30 tes PHPUnit/704 asersi. Playwright memeriksa P01–P06, status nav, tema tersimpan, footer pada 1440/390 px, dan tile OSM nyata.
- Pada M5.7.8, baseline 31 tes/719 asersi dan hasil final 33 tes/751 asersi lulus. Audit Composer/npm melaporkan nol advisori. Pada M5.7.10, seluruh PHPUnit lulus **35 tes/759 asersi**. Pint penuh, lint JS, build Vite, dan kompilasi Blade lulus. Build masih memberi peringatan Fontaine opsional. [Quality gate dan metrik](AUDIT_PUBLIC.md)
- Playwright M5.7.10 di port 8000 dengan aset build memeriksa navigasi berulang, kedua tema, desktop 1440 px dan seluler 390 px, navbar aktif, Choices P01, FAQ, empty state, filter GET P02, satelit P06, serta back/forward. Pilihan Paringin/Paringin Timur dipulihkan saat kembali dan setiap peta memiliki satu instance. P03 memakai HTML fixture berizin melalui intersepsi browser karena database lokal kosong. Regresi final selesai tanpa exception halaman dan sesi browser ditutup.

### Lanjutan yang masih terbuka

- P06 memakai batas BIG lokal, peta OSM dan satelit MapTiler. Titik penawaran memerlukan izin yang berlaku. [Sumber dan selisih kode wilayah](GEO_P06.md)
- Untuk preview, jalankan `npm.cmd run build` dan buka aplikasi di port 8000 dengan `VITE_HMR=false` (default). Untuk regresi, jalankan `php vendor/phpunit/phpunit/phpunit --colors=never` dari root dengan MariaDB XAMPP aktif. Gunakan `properti_balangan_test` untuk fixture dan uji rollback. [Panduan aset](TRD.md#aset-vite-untuk-preview-lokal)
- Lifecycle peta ada di `resources/js/property-map.js`: inisialisasi melalui `livewire:navigated`, pelepasan map/listener/observer melalui `livewire:navigating`, dan pengabaian hasil async dari halaman lama. Pertahankan mekanisme ini saat menambah alur navigasi.
- Choices publik memakai `NavigationChoices`, `NavigationChoicesOffline`, dan trait `CleansChoicesNavigation`. Renderer turunan mengubah listener cleanup maryUI menjadi sekali jalan. Periksa kembali kompatibilitas template serta `PublicNavigationTest` saat upgrade maryUI.
- Setelah perbaikan retensi Choices, node stabil sekitar 7.380 dan listener 452 pada enam putaran. Heap masih meningkat dari sekitar 6,19 menjadi 7,17 MB pada sampel pendek. Batas heap sesi produksi panjang dan P03 berdata produksi belum dipastikan. [Rincian retensi](AUDIT_PUBLIC.md)
- Pekerjaan privat yang masih terbuka mencakup pengajuan dan pembaruan penawaran dari sisi pemilik. Gunakan `auth:web`, Gate, dan Policies. Form O02 harus memvalidasi spesifikasi kamar setelah kategori dipilih serta mengosongkan kedua field untuk Tanah. Tawarkan desa/kelurahan aktif dan pertahankan referensi historis Wonorejo. [Roadmap](IMPLEMENTATION_PLAN.md) · [Kebutuhan input](TRD.md#query-dan-ui)
- Catat hasil Black Box penelitian dari eksekusi aktual setelah alur terkait tersedia. Regresi teknis di atas mendukung pengujian tersebut. [Rencana tes](TEST_PLAN.md)
- P04 Tentang Kami tersedia pada `/tentang-kami`; halaman memakai aset lokal Tugu Paringin dan tautan filter kategori/wilayah. [Baseline P04](../DESIGN.md#p04--tentang-kami).
- P05 Panduan tersedia pada `/panduan`. Kontak admin memakai `ADMIN_WHATSAPP_NUMBER` di `.env` dalam format digit internasional tanpa tanda `+`. Jika nomor kosong atau tidak valid, CTA WhatsApp tidak tampil. Admin dan pemilik dapat membuka `/login` secara langsung. [Baseline P05](../DESIGN.md#p05--panduan)

- Audit M5.7.8–M5.7.10, status quality gate, cleanup, dan metrik sebelum/sesudah tercatat di [AUDIT_PUBLIC.md](AUDIT_PUBLIC.md).

## Konteks penelitian
Judul: Rancang Bangun Sistem Informasi Promosi dan Pencarian Properti Sewaan Berbasis Web di Kabupaten Balangan. Skripsi S1 SI, satu pengembang. Objek rumah, kos, tanah dan ruko di Balangan. Studi pendahuluan tujuh pemilik dan observasi: promosi Facebook, WhatsApp dan kenalan; informasi harga/lokasi/fasilitas/ketersediaan kadang tidak lengkap atau mutakhir; calon penyewa sering bertanya ulang; beberapa pemilik membutuhkan bantuan promosi. Jangan generalisasi ke seluruh pemilik Balangan.

As-Is: promosi melalui kanal tersebut, calon penyewa menghubungi penawar, pembaruan iklan tidak selalu konsisten. Belum ada website/admin publikasi dalam As-Is. To-Be: empat proses di PRD. Pemeriksaan admin adalah kelengkapan/kesesuaian informasi, bukan legalitas/inspeksi fisik.

Dosen mengarahkan ke BAB III, belum menyetujui Waterfall secara eksplisit. Konfirmasi kebutuhan di awal dan Black Box Testing terdokumentasi setelah implementasi. Jangan mengarang hasil penelitian atau pengujian.

## Keputusan dan batasan
Lihat BUSINESS_RULES.md. Admin membuat akun pemilik; pemilik boleh tanpa akun; calon penyewa tidak punya akun. Kontak langsung WhatsApp pemilik. Tidak ada role perantara, booking, pembayaran, kontrak, chat, AI, aplikasi native, atau verifikasi legal otomatis. Informasi ketentuan pembayaran sewa dicatat sebagai teks jika relevan.

Keputusan setelah audit M3.1 mencakup Laravel 13 tanpa starter kit, Livewire 4, maryUI, Fortify tanpa registrasi publik dan MariaDB. Codex menggunakan gambar referensi serta DESIGN.md untuk UI. Semua perubahan penawaran yang diajukan pemilik wajib review admin. Aturan terkini tercatat di [A01–A06](BUSINESS_RULES.md).

## Audit awal Windows (hasil terminal pengguna)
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

Audit M3.1 mencatat bahwa klien MariaDB ada di `C:/xampp/mysql/bin/mysql.exe` di luar PATH. Saat itu MariaDB belum aktif dan workspace masih berupa paket dokumen. Status koneksi, dependensi, dan aplikasi terbaru tercatat pada bagian status di atas.

## M5.8.1 — Dashboard Admin A01 V2.2

Admin aktif diarahkan ke `/admin/dashboard` setelah login biasa. A01 menampilkan statistik, empat grafik dan lima pengajuan terbaru dari database, dengan pemeriksaan akses di rute dan Livewire. Periksa membuka ringkasan pengajuan. Pengaturan Profil membuka ringkasan akun. A02–A06, keputusan review, serta edit profil menunggu fase terkait. [Desain](../DESIGN.md#a01--dashboard-admin-v22) · [Rancangan teknis](TRD.md#dashboard-admin-a01-m581)

Playwright CLI pada 1440 dan 390 px memeriksa akses tamu/pemilik, login admin, data kosong, enam statistik dan empat dataset, sidebar/drawer, tema, dialog pengajuan/profil, navigasi publik, logout, dan pelepasan instans grafik. Chart.js tidak dimuat pada Beranda. Fixture browser dihapus dari database uji.

Regresi MariaDB lulus 38 tes dan 798 asersi. Pint, lint JavaScript, dan build Vite lulus. Build masih melaporkan peringatan paket fontaine opsional.

## M5.8.2 — Kelola Penawaran A02 V1.0

Admin aktif dapat membuka `/admin/properti` langsung. Daftar menampilkan tiga statistik, jumlah per status, filter, urutan, serta pagination 10 data. Drawer membedakan status publikasi, ketersediaan, dan visibilitas publik. Soft delete merekam admin dan waktu penghapusan serta langsung menutup akses publik. Tambah, Edit, dan Periksa menunggu modul A04 dan A03. [Desain](../DESIGN.md#a02--kelola-penawaran-v10) · [Rancangan teknis](TRD.md#kelola-penawaran-a02-m582)

Regresi penuh lulus 41 tes dengan 864 asersi di MariaDB uji. Playwright CLI pada 1440 dan 390 px memeriksa RBAC, filter, urutan, pagination, loading, hasil kosong, dropdown, drawer, pembatalan dan konfirmasi hapus, serta URL detail, foto, dan kontak sebelum dan sesudah soft delete. Kedua tema terverifikasi. Pint, lint JS, dan build Vite lulus.
