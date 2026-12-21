# Aturan bisnis — keputusan M5.2
BR12. Lokasi Saya bersifat opsional dan izin diminta setelah pengunjung menekan tombol. Titik pengguna di Balangan dan lingkaran akurasi ditampilkan untuk sesi halaman saja. Posisi di luar kabupaten memunculkan status. Koordinat pengguna tidak dikirim ke backend, analitik, atau penyedia peta dan tidak disimpan.
BR13. Satelit MapTiler memakai paket Free. Jika akses tidak dikonfigurasi atau gagal, gunakan peta jalan OSM. Pergantian peta dasar tidak mengubah filter, titik penawaran, batas, atau posisi tampilan. Preview P03 mengikuti persetujuan lokasi BR11. Tautan Google Maps membuka koordinat publik yang disetujui atau pencarian alamat.
BR14. P01 menampilkan maksimal enam penawaran terbaru yang memenuhi BR08. P01, P02, P03, dan P06 serta rute foto dan kontak menyembunyikan fixture demo di luar `APP_ENV=local`.

## Keputusan eksplisit pengguna
BR01. Pengajuan baru pemilik harus diperiksa admin sebelum terbit.
BR02. Seluruh perubahan penawaran yang diajukan pemilik wajib diperiksa dan disetujui admin sebelum ditampilkan kembali. Penawaran disembunyikan sejak pengajuan sampai disetujui, termasuk saat revisi.
BR03. Perubahan ketersediaan kedua arah oleh pemilik harus disetujui admin; penawaran disembunyikan saat menunggu.
BR04. Admin dapat menambah, memperbarui dan menerbitkan langsung setelah pemeriksaan dan izin pemilik, tanpa antrean persetujuan tindakan sendiri.
BR05. Admin membuat akun melalui jalur privat. Registrasi publik ditutup.
BR06. Pemilik tidak wajib punya akun. Identitas pemilik tetap tercatat. Admin dapat menghubungkan akun kemudian.
BR07. Calon penyewa menghubungi langsung WhatsApp pemilik, termasuk penawaran bantuan admin. Publikasi penawaran dan kontak WhatsApp memerlukan persetujuan pemilik yang tercatat.
BR08. Katalog, URL detail, foto, dan tautan WhatsApp hanya menampilkan penawaran terbit, tersedia, belum dihapus, dan memiliki kedua persetujuan yang berlaku. Properti disewa tetap di dashboard pihak yang berwenang.
BR09. Admin/pemilik punya hak berbeda; pemilik hanya mengelola miliknya. Pengunjung tidak membutuhkan akun.
BR10. maryUI dan MariaDB disetujui. Black Box Testing tetap; Waterfall sementara.
BR11. P06 menghitung penawaran yang lolos BR08, termasuk yang belum memiliki pin. P03 dan P06 hanya menampilkan titik asli yang diberikan secara eksplisit dan diizinkan pemilik untuk pasangan tersebut. Admin mencatat waktu dan sumber persetujuan lokasi secara terpisah dari persetujuan A04. Pencabutan menyembunyikan titik dan perubahan koordinat memerlukan persetujuan baru. Alamat administratif tetap mengikuti aturan penawaran. Jangan membuat pin dari alamat, titik tengah wilayah, atau perkiraan. Titik ilustratif dari `TemporaryDemoSeeder` hanya untuk review P06 di lingkungan lokal dan diberi penanda demo.

## Keputusan A01–A06

| ID | Keputusan |
|---|---|
| A01 | Sewa bulanan atau tahunan. Usulan teknis M5.2 adalah satu harga rupiah bulat yang positif dan satu periode per penawaran. Filter rentang harga dan pengurutan harga hanya berlaku setelah satu periode dipilih. Ketentuan pembayaran dapat dicatat sebagai teks opsional. |
| A02 | Kecamatan dan desa/kelurahan dipilih melalui dropdown bertingkat dari data wilayah Balangan yang tervalidasi. Alamat lengkap wajib dan pasangan kecamatan dengan desa/kelurahan diperiksa di server. |
| A03 | Pengajuan dan publikasi memerlukan 1–5 foto JPG/JPEG/PNG/WebP. Maksimal 2 MB per foto saat unggah, urutan pertama menjadi foto utama, dan server mengompresi gambar secara otomatis. Draf baru boleh disimpan sebelum memiliki foto. |
| A04 | Admin mencatat persetujuan publikasi penawaran dan persetujuan penggunaan kontak WhatsApp sebelum publikasi. Keduanya dicatat per penawaran dengan waktu dan catatan sumber. Persetujuan WhatsApp mengikuti nomor yang disetujui. Jika salah satu persetujuan dicabut atau nomor berubah, penawaran disembunyikan sampai persetujuan yang berlaku tersedia. Perubahan nomor publik dilakukan melalui admin setelah konfirmasi pemilik. |
| A05 | Status publikasi adalah `draft`, `pending`, `revision_required`, dan `published`. Status ketersediaan adalah `available` dan `rented`. Semua perubahan penawaran yang diajukan pemilik memerlukan review admin. Penawaran tersembunyi sejak diajukan dan sepanjang pemeriksaan atau revisi. |
| A06 | Admin dan pemilik memakai satu halaman login. Admin membuat akun, membantu reset kata sandi, dan menonaktifkan akun. Kata sandi baru minimal 6 karakter tanpa syarat huruf kapital, huruf kecil, angka, atau simbol, serta wajib dikonfirmasi. Admin dapat melakukan soft delete penawaran. Hard delete penawaran melalui UI ditiadakan. |

## Transisi status

`availability_status` menyimpan ketersediaan yang sudah disetujui. Nilainya boleh kosong sebelum persetujuan pertama. `requested_availability_status` menyimpan usulan hingga keputusan admin.

| Dari | Tindakan | Ke |
|---|---|---|
| draft | pemilik kirim data valid | pending |
| pending | admin setujui setelah cek kelengkapan dan kedua persetujuan | published, terapkan usulan ketersediaan jika ada |
| pending | admin minta revisi dengan alasan | revision_required; tidak publik |
| revision_required | pemilik perbaiki lalu kirim | pending |
| published | pemilik ajukan perubahan penawaran yang valid | pending; langsung sembunyikan |
| draft/pending/revision_required/published | admin memublikasikan langsung setelah cek kelengkapan dan kedua persetujuan | published, tetapkan ketersediaan valid |

Saat pending, pemilik tidak dapat mengubah pengajuan. Admin mengembalikan revisi dengan alasan agar pemilik dapat memperbaiki dan mengajukan ulang. Transisi dijalankan secara atomik dari status yang valid. Ketersediaan lama tetap tercatat sampai usulan disetujui. Perubahan pada penawaran terbit disimpan saat pengajuan dan versi publik langsung disembunyikan. Form yang belum diajukan tidak mengubah data publik. Keputusan review dan publikasi langsung dicatat. Ketersediaan adalah status yang dicatat pengelola.

## Dampak penonaktifan dan penghapusan

- Akun nonaktif kehilangan akses login dan akses privat dari sesi lama. Penawaran tetap mengikuti status dan persetujuannya. Identitas pemilik tetap tercatat.
- Soft delete merupakan tindakan admin di luar transisi publikasi. Penawaran dan fotonya langsung dikeluarkan dari akses publik, termasuk URL langsung. Riwayat dan metadata dipertahankan.
- Admin mengelola kategori dan fasilitas tanpa aksi hapus. Pilihan awal fasilitas P02 adalah Garasi, Wi-Fi, Dapur, AC, Furniture, Akses Jalan, Security, dan Angkutan Sampah. Pilihan baru dan filter publik memakai master data aktif. Filter gabungan mencocokkan semua fasilitas yang dipilih. Penonaktifan mempertahankan relasi dan informasi penawaran lama.

Keputusan A01–A06 menjadi acuan rancangan. Penerapan skema menunggu otorisasi fase implementasi.

### Spesifikasi kamar P03 V1.2

Rumah, Kos, dan Ruko dapat mencantumkan jumlah kamar tidur dan kamar mandi secara opsional. Nilai harus bilangan bulat nonnegatif. Nilai 0 menyatakan kamar memang tidak ada, sedangkan NULL menyatakan belum dicatat dan tidak ditampilkan. Tanah tidak menerima kedua spesifikasi. Form input admin A04 dan pemilik O02 harus menyembunyikan serta mengosongkan kedua field ketika kategori berubah menjadi Tanah. Input dan perubahan dari pemilik mengikuti aturan review A05.

Aturan kamar melekat pada identitas tetap kategori bawaan, termasuk jika namanya diedit. Kategori tambahan belum memiliki aturan kamar, sehingga A04 dan fondasi O02 memperlakukannya sebagai kategori tanpa spesifikasi kamar.
