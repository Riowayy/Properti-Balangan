# PRD MVP v1.0 — Properti Sewaan Balangan
Status: kebutuhan diselaraskan dengan keputusan A01–A06 pada M5.2. Implementasi bisnis menunggu otorisasi fase terkait.

## Sasaran
Memusatkan informasi penawaran, membantu pemilik mengajukan/mengelola penawaran, memberikan admin mekanisme pemeriksaan, memudahkan calon penyewa menemukan properti tersedia dan kontak langsung. Bukan jaminan legalitas/ketersediaan aktual.

## Kebutuhan per proses bisnis
| ID | Proses | Acceptance criteria |
|---|---|---|
| F01 | Pengajuan Penawaran Properti Sewaan | Pemilik aktif dapat membuat draf dan mengajukan miliknya. Isi satu harga rupiah positif dengan periode bulanan/tahunan, pasangan kecamatan dan desa/kelurahan dari dropdown bertingkat, alamat lengkap, kategori, judul, dan deskripsi. Pilih fasilitas bila ada. Validasi server menerima 1–5 foto saat pengajuan, maksimal 2 MB per foto, JPG/JPEG/PNG/WebP, dikompresi otomatis dengan foto pertama sebagai utama. Penawaran belum tampil selama review. |
| F02 | Pengajuan Penawaran Properti Sewaan | Admin membuat identitas pemilik dengan/tanpa akun, membuat penawaran atas izin pemilik. Akun dibuat admin, tidak ada signup publik. |
| F03 | Pemeriksaan dan Publikasi Penawaran Properti | Admin aktif melihat antrean dan detail, menyetujui atau meminta revisi dengan alasan, dan menyimpan keputusan. Persetujuan atau publikasi langsung mensyaratkan data lengkap, persetujuan publikasi pemilik dan persetujuan WhatsApp yang tercatat. |
| F04 | Pencarian dan Penyajian Informasi Properti | Pengunjung tanpa akun memfilter kategori, lokasi, rentang harga pada periode yang sama, dan fasilitas dengan pagination. Katalog, detail, foto, dan WhatsApp memakai satu aturan visibilitas untuk penawaran `published` dan `available`, belum dihapus, serta memiliki kedua persetujuan yang berlaku. URL langsung mengikuti aturan yang sama. |
| F05 | Pencarian dan Penyajian Informasi Properti | Detail berisi foto, kategori, lokasi lengkap, deskripsi, fasilitas, satu harga dan periode, status terakhir, ketentuan pembayaran opsional, serta tautan langsung ke nomor WhatsApp pemilik yang disetujui. |
| F06 | Pengelolaan dan Pembaruan Informasi Properti | Semua perubahan penawaran yang diajukan pemilik, termasuk ketersediaan kedua arah, wajib review admin. Status publikasi memakai `draft`, `pending`, `revision_required`, dan `published`, dengan ketersediaan `available` atau `rented`. Penawaran tersembunyi sepanjang pending/revisi. Admin dapat memperbarui langsung setelah cek dan izin. Soft delete oleh admin langsung menyembunyikan penawaran. |
| F07 | Pendukung empat proses | Satu login untuk admin/pemilik, logout dan profil sendiri. Admin membuat akun, membantu reset kata sandi, menonaktifkan akun, dan mengelola identitas pemilik serta kategori/fasilitas. Akun nonaktif kehilangan akses login dan sesi privat yang sudah ada. RBAC dan Policies berlaku di server. |

## Halaman

P03 V1.2 menampilkan spesifikasi kamar yang tercatat sebelum deskripsi. Kartu P01/P02/P06 dan popup P06 menampilkan spesifikasi yang sama jika relevan. A04 dan O02 menyediakan field opsional jumlah kamar tidur dan kamar mandi untuk Rumah, Kos, dan Ruko sesuai F01. P02 menyediakan Terbaru, Harga Terendah, dan Harga Tertinggi. Urutan harga memerlukan satu periode, mempertahankan filter aktif, dan kembali ke halaman pertama.
Publik: beranda/katalog (dapat digabung), detail, login. Pemilik: dashboard/daftar properti saya, form buat/edit, status dan catatan review (boleh menyatu), profil. Admin: dashboard/antrean, detail review, daftar/form properti, pemilik dan akun (boleh menyatu), kategori/fasilitas, profil.

## Matriks akses
| Aktivitas | Admin aktif | Pemilik akun aktif | Publik |
|---|---|---|---|
| Katalog/detail/foto/WhatsApp publik | Sesuai scope publik | Sesuai scope publik | Sesuai scope publik |
| Login/logout | Ya | Ya | Tidak perlu |
| Data pemilik dan akun | Kelola, buat akun, bantu reset, nonaktifkan | Profil sendiri, kontak publik lewat admin | Tidak |
| Lihat penawaran privat | Penawaran yang dikelola | Milik sendiri yang belum dihapus | Tidak |
| Draf/submit/edit penawaran | Buat atau edit atas izin pemilik | Ajukan perubahan milik sendiri sesuai status | Tidak |
| Review/publikasi dan pencatatan persetujuan | Ya, validasi data dan izin | Tidak | Tidak |
| Ubah ketersediaan | Langsung setelah cek dan izin | Ajukan persetujuan | Tidak |
| Soft delete penawaran | Ya | Tidak | Tidak |
| Master kategori/fasilitas | Kelola (A06) | Baca pilihan | Baca filter |

## Nonfungsional
Responsif desktop/mobile, aksesibilitas dasar, server-side RBAC/ownership/validation/CSRF, foto aman, query paginated, tanpa layanan eksternal tambahan. Pertahankan UI baseline yang disetujui. Status terakhir bukan pemeriksaan real-time.

## Di luar lingkup
Reservasi, pembayaran, transaksi sewa, kontrak, chat, AI, rating, marketplace berbayar, peta/geotag kompleks, legal/physical verification otomatis, native app, akun calon penyewa, dan hard delete penawaran melalui UI.

## Gerbang MVP
F01–F07 memenuhi acceptance criteria; pengujian Black Box dicatat aktual; tes regresi dan browser Playwright untuk UI; tidak ada akses lintas pemilik atau kebocoran data belum terbit/disewa. Keputusan rinci di BUSINESS_RULES.md; rancangan skema di ERD.md.
