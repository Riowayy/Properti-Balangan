# Rencana pengujian v1.0

Black Box Testing adalah pengujian fungsional penelitian. Feature tests dan Playwright CLI mendukung regresi. Kasus Black Box di bawah belum dijalankan secara lengkap. [Audit M5.6](IMPLEMENTATION_PLAN.md#audit-final-fondasi-m56) memuat bukti regresi autentikasi, akses, dan fondasi teknis.

| ID | Fitur | Skenario / input | Hasil diharapkan |
|---|---|---|---|
| BB01 | F07 | Login admin/owner kredensial benar/salah | Masuk role benar / ditolak |
| BB02 | F02/F07 | Pengunjung cek UI login dan coba GET/POST /register serta akses route admin, lalu owner coba akses admin | Tautan/form registrasi absen, GET/POST registrasi ditolak tanpa membuat akun, dan akses admin ditolak |
| BB03 | F02 | Admin buat identitas tanpa akun lalu hubungkan akun | Properti tetap milik identitas yang sama |
| BB04 | F01 | Simpan draf, submit valid | Draft lalu pending; tidak publik |
| BB05 | F01/F03 | Ajukan atau publikasikan 0, 1, 5, dan 6 foto. Coba JPG/JPEG/PNG/WebP, MIME palsu, foto tepat 2 MB dan di atas 2 MB, serta kegagalan kompresi | Hanya 1–5 foto valid dan maksimal 2 MB per foto diterima. Server mengompresi otomatis, foto pertama jadi utama, dan kegagalan mempertahankan data/status |
| BB06 | F07 | Owner A akses/edit URL/action milik B | Ditolak server, data B tidak berubah |
| BB07 | F03 | Admin approve pengajuan available | Published+available tampil |
| BB08 | F03 | Admin minta revisi, owner koreksi/submit | Catatan terlihat; tersembunyi sampai approve |
| BB09 | F03 | Admin input/edit langsung dengan serta tanpa masing-masing persetujuan | Publikasi memerlukan kedua persetujuan dengan waktu dan sumber tercatat. Keputusan admin dan ketersediaan tersimpan setelah validasi |
| BB10 | F04 | Filter kategori, kecamatan/desa, harga/periode, fasilitas (sendiri/gabungan), dan pindah halaman | Hasil sesuai seluruh filter, pilihan desa direset saat kecamatan berubah, dan pagination mempertahankan filter |
| BB11 | F04 | Akses katalog/detail/foto draft/pending/revisi/rented termasuk URL langsung | Tidak tampil, akses ditolak/404 |
| BB12 | F05 | Detail listing available; klik WA | Informasi benar, WA pemilik bukan admin |
| BB13 | F06 | Owner ajukan perubahan penawaran, uji perwakilan perubahan kecil pada deskripsi dan perubahan harga/foto/fasilitas | Setiap pengajuan masuk pending, versi publik disembunyikan sejak submit dan sepanjang revisi, lalu tampil kembali jika disetujui dan tersedia |
| BB14 | F06 | Owner available→rented, approve | Hidden saat pending dan setelah rented; status approved berubah saat approve |
| BB15 | F06 | Owner rented→available, approve | Hidden saat pending, tampil setelah approve |
| BB16 | F06 | Admin update ketersediaan dua arah dengan izin | Visibilitas berubah sesuai status tanpa antrean |
| BB17 | F03/F06 | Owner coba menyetujui atau edit pending. Admin membuka pengajuan lama lalu memutuskan setelah revisi dan submit ulang | Ditolak, versi pengajuan terkini dan status tetap konsisten |
| BB18 | F07 | Admin menonaktifkan akun yang sedang login, lalu coba login dan akses privat/action Livewire dengan sesi lama | Login dan akses privat ditolak. Identitas dan penawaran tetap tersimpan |
| BB19 | F04/F05 | Empty filter, mobile/desktop, loading/error | State jelas, tidak overflow, kontrol berfungsi |
| BB20 | F03/F04/F05 | Salah satu persetujuan hilang atau dicabut. Ubah nomor WhatsApp dan coba kembalikan nomor lama. Cek katalog dan URL langsung | Penawaran, foto, dan tautan WhatsApp tetap tersembunyi sampai kedua persetujuan tercatat dan berlaku untuk nomor saat ini |
| BB21 | F01/F04 | Simpan satu harga dengan periode bulanan atau tahunan. Coba periode di luar pilihan, harga nol/pecahan, beberapa harga, serta filter dan pengurutan harga tanpa periode atau dengan periode berbeda | Hanya satu harga rupiah bulat positif dan satu periode sah tersimpan. Filter dan pengurutan harga memerlukan periode dan hanya membandingkan penawaran pada periode itu |
| BB22 | F01 | Pilih kecamatan dan desa/kelurahan, lalu ubah kecamatan. Kirim pasangan wilayah yang tidak sesuai dan alamat kosong | Daftar desa/kelurahan mengikuti kecamatan dan pilihan lama dikosongkan. Pasangan yang salah atau alamat kosong ditolak di server |
| BB23 | F06 | Owner dan admin mencoba menghapus penawaran, termasuk penawaran terbit. Cek katalog, detail, foto langsung dan data setelah tindakan | Owner ditolak. Admin dapat soft delete. Penawaran langsung tersembunyi dan riwayat tetap tersimpan. UI tidak menyediakan hard delete |
| BB24 | F02/F07 | Owner mencoba membuat akun atau mengirim reset akun lain. Admin membuat akun dan mengirim tautan reset. Penerima menguji lima karakter, enam huruf kecil, dan konfirmasi berbeda | Tindakan owner ditolak. Tautan aktif menerima enam huruf kecil dengan konfirmasi cocok dan menolak lima karakter atau konfirmasi berbeda. Tautan kedaluwarsa, tautan terpakai, kata sandi lama, dan sesi lama ditolak setelah kondisi terkait terpenuhi |

| BB25 | P06/BR12 | Buka peta tanpa izin, tekan Lokasi Saya, lalu uji izin diterima, ditolak, timeout, dan posisi di luar poligon | Tidak ada permintaan izin saat pemuatan. Posisi dalam kabupaten menghasilkan titik biru dan lingkaran akurasi. Kegagalan memberi pesan dan peta tetap dapat dipakai. Koordinat tidak masuk jaringan, penyimpanan, atau analitik |
| BB26 | P03/P06/BR11/BR13 | Uji key Free dibatasi origin, key kosong, serta tile gagal/kuota habis. Ganti layer setelah zoom dan filter. Buka P03 dengan dan tanpa titik publik | Atribusi/logo tampil pada satelit yang berhasil. Peta OSM menggantikan satelit yang gagal dan zoom/filter/marker/cluster/batas tetap. Preview P03 hanya tampil untuk koordinat berizin. Tautan Google Maps tetap berfungsi |

## Pelaksanaan teknis

- P03 V1.2 memeriksa migrasi nullable dan rollback di DB uji, nilai 0 dan NULL, penolakan pecahan/negatif dan spesifikasi Tanah, serta filter yang tetap terbawa di breadcrumb. Verifikasi urutan P02 membandingkan hasil sebenarnya berdasarkan harga dan waktu terbit, memeriksa reset halaman, dan menguji penjagaan periode sebelum pengurutan harga diterapkan.

- M5.7.7A memeriksa pasangan koordinat, perubahan/pencabutan izin, pengecualian titik demo di luar lokal, scope publik P02/P03, fallback P03, dan validitas GeoJSON. M5.7.7B menambah regresi filter Livewire, pasangan wilayah aktif, harga per periode, serta penolakan penawaran privat. Pemeriksaan Playwright mencakup tile OSM, drawer, hasil kosong, sinkronisasi kartu dan popup, cluster, zoom, fullscreen, dan tampilan kedua tema.
- M5.7.7C memakai Playwright CLI di port 8000 dengan CSS build, desktop 1440 px dan seluler 390 px dalam kedua tema. Uji batas kabupaten awal, legenda, izin lokasi, drawer, filter, cluster, detail dari popup, dan fallback P03/P06. Gunakan fixture lokal untuk koordinat berizin dan intersepsi kegagalan tile. Pemeriksaan satelit nyata harus memakai key milik proyek dan memverifikasi tile 200 serta atribusi. Intersepsi bukan hasil uji layanan MapTiler.
- Gunakan database testing terpisah dan data dummy; cek target DB sebelum seeding/reset. Jangan menggunakan data nyata/production. Feature tests untuk policy, workflow, public scope, validation; lint hanya file terkait.
- `DomainSchemaTest` memeriksa 10 tabel, FK dan indeks pendukung, serta penolakan data yang melanggar CHECK atau UNIQUE. Uji skema bersifat teknis dan tidak mengisi hasil kasus Black Box penelitian.
- `AccountAccessTest` memeriksa login dua role, akses silang, penolakan kredensial akun nonaktif, serta pemeriksaan ulang role dan status pada endpoint update Livewire.
- `AdminOwnerManagementTest` mendukung BB03, BB18, dan BB24 dengan membuat dan menghubungkan akun, memeriksa email serta token reset, menguji kegagalan mailer dan pengiriman ulang, mencabut akses sesi lama, serta menguji pencabutan persetujuan setelah perubahan WhatsApp. Pembuatan akun memakai tautan pengaturan kata sandi. SMTP nyata memerlukan pengujian terpisah dengan alamat yang diizinkan.
- `AdminMasterDataTest` memeriksa Policy admin, duplikasi nama dan validasi ikon, penonaktifan dan aktivasi kembali, filter katalog dan peta, penyuntingan A04 dengan relasi historis, serta preservasi aturan kamar ketika nama kategori bawaan berubah. Seeder yang dijalankan ulang harus mempertahankan ID, nama, dan status yang dikelola admin.
- `AdminReviewTest` memastikan checklist A03 mengikuti identitas tetap kategori. Hunian tetap mengizinkan data kamar setelah nama diubah, sedangkan Tanah yang berganti nama memerlukan kedua isian kamar kosong.
- `RentalPolicyTest` memeriksa relasi dan Policies di MariaDB uji. Rute khusus tes menggunakan model binding dan Gate untuk memeriksa baca/ubah penawaran serta baca foto dan catatan review berdasarkan ID. Tes juga memeriksa role, akun nonaktif, penawaran terhapus, dan matriks izin status. Cakupan ini mendukung BB06 dan sebagian BB17/BB23/BB24. Hasil Black Box menunggu alur aplikasi.
- `PublicCatalogTest` memeriksa filter, pagination, penolakan harga lintas periode, penyaringan status dan persetujuan, serta akses URL detail, foto lintas penawaran, dan kontak di MariaDB uji. Seeder fasilitas diuji untuk menjaga relasi historis. Playwright P02 mendukung BB10–BB12, BB19, dan BB21 dengan penawaran uji di desktop dan seluler pada dua tema.
- Verifikasi P03 menambahkan regresi markup breadcrumb, galeri satu/lima foto, modal, identitas pemilik dan tautan kembali dengan filter. Playwright memeriksa pemilihan thumbnail, navigasi/modal, URL WhatsApp, akses penawaran tersembunyi, dan tampilan pada desktop/seluler kedua tema; fixture hanya berada di database uji.
- Verifikasi UI P04 memeriksa breadcrumb dan navbar aktif, pemuatan CSS serta foto hero/Tugu, tautan kategori dan kecamatan ke query katalog yang benar, menu seluler, tema terang/gelap, serta overflow desktop/seluler. Kasus visual ini melengkapi referensi M5.7.5 dan bukan hasil Black Box penelitian.
- Verifikasi UI P05 memeriksa kedua jalur pengajuan, fallback dan konfigurasi nomor WhatsApp, CTA katalog, FAQ satu kolom dan interaksinya, aset SVG/foto, navbar, tema terang/gelap, viewport desktop/seluler, serta regresi P01–P04. Kasus visual ini melengkapi referensi M5.7.6 dan bukan hasil Black Box penelitian.
- Untuk UI, jalankan aplikasi lokal dengan Vite bila diperlukan. Baca skill playwright-cli. Open localhost, snapshot, interaksi (click/fill/filter/submit), cek hasil nyata, error browser, viewport relevan. Uji role dengan sesi terpisah/bersih. Tutup sesi selesai. Jangan gunakan example.com lagi untuk tes aplikasi.
- Tidak ada screenshot otomatis massal; screenshot hanya dengan kebutuhan akademik/desain/debug yang disepakati. Hindari menampilkan kredensial di bukti. Jangan mengklaim lulus tanpa eksekusi. Gunakan verification-before-completion.

Hasil teknis M5.7.7C. Playwright di port 8000 memeriksa P06 dan preview P03 dengan CSS build pada 1440/390 px dalam kedua tema. Peta OSM, pilihan lokasi, filter kecamatan/desa/kategori, reset, fullscreen, cluster, popup, dan navigasi detail diperiksa. Izin lokasi diuji dengan koordinat browser uji, izin ditolak, timeout simulasi, dan posisi luar Balangan. Pergantian layer dan HTTP 429 diuji dengan tile simulasi. Pada pemeriksaan lanjutan, tile MapTiler nyata P03 dan P06 berhasil dengan HTTP 200. Uji fullscreen mencakup roda mouse, wheel dengan pengubah pinch touchpad, klik ganda, pinch dua sentuhan, serta scroll halaman setelah keluar. Fallback HTTP 429 diuji ulang dengan intersepsi. Tes server memeriksa preview demo lokal berizin, penarikan persetujuan lokal, dan penolakan demo di luar lingkungan lokal.

Regresi akhir M5.7.8 meliputi enam penawaran P01, isolasi fixture demo, nomor admin dari env, dan penundaan respons GeoJSON. Lihat [hasil audit publik](AUDIT_PUBLIC.md).

## Format pencatatan hasil
| ID | Tanggal | Input aktual | Hasil aktual | Status (Lulus/Gagal/Belum diuji) | Bukti/catatan |
|---|---|---|---|---|---|
| BBxx | — | — | — | Belum diuji | — |
