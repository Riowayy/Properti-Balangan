---
name: rental-offer-workflow
description: Gunakan untuk pengajuan, review, publikasi, visibilitas, kepemilikan, ketersediaan, dan soft delete penawaran Balangan.
---
# Alur penawaran sewa

- Baca [A01–A06](../../../docs/BUSINESS_RULES.md) dan [ERD](../../../docs/ERD.md). Validasi satu harga bulat dan periode bulanan/tahunan, pasangan wilayah dan alamat, serta 1–5 foto valid dengan kompresi otomatis.
- Kaitkan akun role owner ke identitas pemilik secara opsional. Cek akun aktif, role, status, dan kepemilikan pada setiap akses privat atau action. Admin menangani akun dan soft delete. Status, persetujuan dan kepemilikan ditentukan server.
- Setiap pengajuan pemilik masuk `pending` dan tersembunyi hingga disetujui. Simpan usulan ketersediaan terpisah, jalankan transisi atomik, dan cocokkan versi sebelum mencatat review. Admin dapat memublikasikan langsung setelah cek kelengkapan dan kedua persetujuan.
- Pakai satu scope katalog/detail/foto/WhatsApp untuk penawaran `published` dan `available` yang belum dihapus dan punya persetujuan penawaran serta WhatsApp yang berlaku untuk nomor saat ini.
- Gunakan [rencana tes](../../../docs/TEST_PLAN.md), `playwright-cli` untuk UI terdampak, dan `verification-before-completion` sebelum klaim selesai.
