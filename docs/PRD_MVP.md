# PRD MVP v1.0 — Properti Sewaan Balangan
Status: baseline kebutuhan; A01–A06 menunggu konfirmasi sebelum migrasi.

## Sasaran
Memusatkan informasi penawaran, membantu pemilik mengajukan/mengelola penawaran, memberikan admin mekanisme pemeriksaan, memudahkan calon penyewa menemukan properti tersedia dan kontak langsung. Bukan jaminan legalitas/ketersediaan aktual.

## Kebutuhan per proses bisnis
| ID | Proses | Acceptance criteria |
|---|---|---|
| F01 | Pengajuan Penawaran Properti Sewaan | Pemilik login dapat membuat draf dan submit penawaran sendiri (kategori, judul, harga/periode, lokasi, deskripsi, fasilitas, foto). Validasi server; tidak publik sebelum disetujui. |
| F02 | Pengajuan Penawaran Properti Sewaan | Admin membuat identitas pemilik dengan/tanpa akun, membuat penawaran atas izin pemilik. Akun dibuat admin, tidak ada signup publik. |
| F03 | Pemeriksaan dan Publikasi Penawaran Properti | Admin melihat antrean, detail, setujui atau kembalikan revisi dengan catatan; keputusan tersimpan. Admin dapat langsung publikasi setelah cek dan izin. |
| F04 | Pencarian dan Penyajian Informasi Properti | Pengunjung tanpa akun mencari dan memfilter berdasarkan kategori, lokasi, harga, fasilitas; pagination; hanya published+available; URL detail/media tersembunyi diblokir. |
| F05 | Pencarian dan Penyajian Informasi Properti | Detail berisi foto, kategori, lokasi, deskripsi, fasilitas, harga dan periode, status terakhir, ketentuan pembayaran jika ada, serta tautan WA langsung pemilik dengan izin. |
| F06 | Pengelolaan dan Pembaruan Informasi Properti | Seluruh perubahan penawaran yang diajukan pemilik wajib disetujui admin, termasuk perubahan ketersediaan kedua arah. Penawaran langsung tersembunyi sejak pengajuan dan selama pending/revisi. Admin mengelola langsung setelah cek dan izin pemilik. Properti disewa tidak publik. |
| F07 | Pendukung empat proses | Login admin/pemilik, logout, profil, pengelolaan akun/pemilik, master kategori/fasilitas; pembatasan server-side. |

## Halaman
Publik: beranda/katalog (dapat digabung), detail, login. Pemilik: dashboard/daftar properti saya, form buat/edit, status dan catatan review (boleh menyatu), profil. Admin: dashboard/antrean, detail review, daftar/form properti, pemilik dan akun (boleh menyatu), kategori/fasilitas, profil.

## Matriks akses
| Aktivitas | Admin | Pemilik akun aktif | Publik |
|---|---|---|---|
| Katalog/detail publik/kontak WA | Ya | Ya | Ya |
| Login/logout | Ya | Ya | Tidak perlu |
| Data pemilik dan akun | Kelola | Profil sendiri, kontak publik lewat admin (A04) | Tidak |
| Draf/submit/edit listing | Semua dengan izin | Hanya milik sendiri | Tidak |
| Review/publikasi | Ya | Tidak | Tidak |
| Ubah ketersediaan | Langsung setelah cek dan izin | Ajukan persetujuan | Tidak |
| Master kategori/fasilitas | Kelola (A06) | Baca pilihan | Baca filter |

## Nonfungsional
Responsif desktop/mobile, aksesibilitas dasar, server-side RBAC/ownership/validation/CSRF, foto aman, query paginated, tanpa layanan eksternal tambahan. Pertahankan UI baseline yang disetujui. Status terakhir bukan pemeriksaan real-time.

## Di luar lingkup
Reservasi, pembayaran, transaksi sewa, kontrak, chat, AI, rating, marketplace berbayar, peta/geotag kompleks, legal/physical verification otomatis, native app, akun calon penyewa. Tidak ada klaim transaksi berhasil.

## Gerbang MVP
F01–F07 memenuhi acceptance criteria; pengujian Black Box dicatat aktual; tes regresi dan browser Playwright untuk UI; tidak ada akses lintas pemilik atau kebocoran data belum terbit/disewa. Keputusan rinci di BUSINESS_RULES.md; rancangan skema di ERD.md.
