# Paket perancangan Properti Sewaan Balangan v1.0
5 Desember 2026 · Fondasi teknis terverifikasi dan keputusan bisnis M5.2 terdokumentasi.

Judul: Rancang Bangun Sistem Informasi Promosi dan Pencarian Properti Sewaan Berbasis Web di Kabupaten Balangan.

## Cara penggunaan
1. Buka folder proyek yang memuat paket dokumen. Jika menyalin paket ke repo lain, bandingkan file sebelum menggantinya.
2. Baca `docs/BUSINESS_RULES.md` dan `docs/ERD.md` untuk keputusan A01–A06 dan proposal skema. Instalasi serta migrasi memerlukan izin sesuai fase.
3. Buka Codex dari root yang memiliki `AGENTS.md`. Gunakan prompt audit di `PROMPT_CODEX_RINGKAS.md` untuk pemeriksaan tanpa perubahan.
4. Lanjutkan satu gerbang pada `docs/IMPLEMENTATION_PLAN.md` setiap kali pengguna menyetujui.

## Status
- M0 audit dasar selesai; M1 pilihan maryUI selesai. Database MariaDB disetujui.
- M3 menyiapkan dokumentasi dan Git. M4 memverifikasi Laravel 13 tanpa starter kit, Livewire 4, maryUI, Fortify tanpa registrasi publik, dan MariaDB. Gerbang role admin/pemilik masih terbuka. Lihat [hasil audit](docs/IMPLEMENTATION_PLAN.md#audit-m46).
- M5.2 menetapkan A01–A06 dan menyelaraskan ERD, PRD, TRD, rencana tes dan skill proyek. Lihat [handoff](docs/HANDOFF.md) untuk status dan pekerjaan tersisa.
- Baseline UI per halaman menggunakan gambar referensi dan [DESIGN.md](DESIGN.md) sesuai [workflow UI](docs/UI_WORKFLOW.md). Baseline halaman bisnis menunggu persetujuan.
- Waterfall menunggu persetujuan dosen. Kasus Black Box penelitian belum selesai diuji.

## Sumber dan prioritas
Paket memperbarui tujuh berkas ZIP handoff awal, menggunakan HANDOFF_DEV_PROPERTI_SEWAAN_BALANGAN(1).md dan REVIEW_PRD_MVP_PROPERTI_BALANGAN_DRAFT.md serta keputusan percakapan 5 Desember 2026. Aturan bisnis yang disetujui di `docs/BUSINESS_RULES.md` menggantikan usulan lama yang bertentangan; detail skema di `docs/ERD.md`. Jangan menggunakan draft lama sebagai acuan implementasi.
