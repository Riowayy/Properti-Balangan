# Aturan bisnis v1.0

## Keputusan eksplisit pengguna
BR01. Pengajuan baru pemilik harus diperiksa admin sebelum terbit.
BR02. Seluruh perubahan penawaran yang diajukan pemilik wajib diperiksa dan disetujui admin sebelum ditampilkan kembali. Penawaran disembunyikan sejak pengajuan sampai disetujui, termasuk saat revisi.
BR03. Perubahan ketersediaan kedua arah oleh pemilik harus disetujui admin; penawaran disembunyikan saat menunggu.
BR04. Admin dapat menambah, memperbarui dan menerbitkan langsung setelah pemeriksaan dan izin pemilik, tanpa antrean persetujuan tindakan sendiri.
BR05. Akun pemilik dibuat admin; tidak ada registrasi publik.
BR06. Pemilik tidak wajib punya akun. Identitas pemilik tetap tercatat. Admin dapat menghubungkan akun kemudian.
BR07. Calon penyewa menghubungi langsung WhatsApp pemilik, termasuk listing bantuan admin, dengan izin publikasi kontak.
BR08. Katalog publik hanya penawaran terbit dan tersedia; properti disewa tetap di dashboard. Terapkan juga untuk URL detail dan akses media publik.
BR09. Admin/pemilik punya hak berbeda; pemilik hanya mengelola miliknya. Pengunjung tidak membutuhkan akun.
BR10. maryUI dan MariaDB disetujui. Black Box Testing tetap; Waterfall sementara.

## Rancangan status teknis
Publikasi: draft, pending, revision_required, published. Ketersediaan: available, rented (nullable sebelum persetujuan pertama). `requested_availability_status` menyimpan usulan sampai disetujui.

| Dari | Tindakan | Ke |
|---|---|---|
| draft | pemilik kirim data valid | pending |
| pending | admin setujui | published; terapkan usulan ketersediaan jika ada |
| pending | admin minta revisi dengan alasan | revision_required; tidak publik |
| revision_required | pemilik perbaiki lalu kirim | pending |
| published | pemilik ajukan perubahan penawaran yang valid | pending; langsung sembunyikan |
| draft/pending/revision_required/published | admin menyimpan publikasi setelah cek dan izin | published; tetapkan ketersediaan valid |

Saat pending, pemilik tidak dapat mengubah pengajuan yang sedang diperiksa; admin mengembalikan revisi jika perlu. Transisi harus atomik dan hanya dari status yang sah. Status ketersediaan lama tetap pada kolom approved; usulan baru belum efektif. Jika revisi diminta, usulan masih dapat diperbaiki lalu dikirim ulang. Tidak ada penolakan permanen, rollback otomatis, arsip/hapus listing sebagai fitur MVP tanpa persetujuan tambahan. Data penawaran dapat ditimpa saat pengajuan dan hanya ditampilkan kembali setelah disetujui. Form edit yang belum diajukan tidak mengubah visibilitas. Review dan perubahan admin dicatat seperlunya. Ketersediaan bukan verifikasi real-time.

## Baseline asumsi teknis — konfirmasi sebelum migrasi
A01. Periode sewa harian/bulanan/tahunan; harga rupiah positif, bandingkan rentang dengan periode yang sama. Apakah periode lain dibutuhkan? Ketentuan pembayaran opsional teks saja (handoff awal).
A02. Lokasi kecamatan, desa/kelurahan, alamat teks; tanpa geotag. Validasi wilayah Balangan menggunakan data acuan yang diperiksa, bukan daftar rekaan.
A03. Minimal 1 foto saat submit, maksimal 5 foto, 2 MB per foto, JPG/JPEG/PNG/WebP; foto pertama sebagai utama.
A04. Admin mencatat izin pemilik sebagai catatan sumber/waktu pada setiap publikasi langsung; persetujuan publikasi nomor WA dan informasi lokasi/foto didokumentasikan. Nomor WA hanya dapat diubah admin setelah konfirmasi pemilik, tidak ada jalur bypass review. Jika izin kontak dicabut, sembunyikan penawaran terkait sampai kontak valid/izin kembali. Kebijakan ini usulan, bukan fakta wawancara.
A05. Empat status publikasi di atas, tanpa status ditolak permanen. Pending terkunci untuk pemilik, perbaikan lewat revisi; status awal usulan available. Akun dinonaktifkan berarti tidak dapat login/mutasi, tidak otomatis menghapus penawaran. Profil pemilik: perubahan kontak publik melalui admin.
A06. Admin dan pemilik memiliki login tunggal; admin menyediakan password awal aman, penggantian password melalui sesi terautentikasi; mekanisme pemulihan oleh admin bila belum ada email terkonfigurasi. Master kategori/fasilitas dikelola admin dengan pembatasan penghapusan yang masih direferensikan. Tidak ada hard delete penawaran via UI pada MVP.

Jangan menjadikan asumsi sebagai hasil studi lapangan. Jika belum disepakati, hentikan migrasi final untuk bagian terkait.
