# Paket perancangan Properti Sewaan Balangan v1.0
5 Desember 2026 · Dokumentasi baseline, belum implementasi.

Judul: Rancang Bangun Sistem Informasi Promosi dan Pencarian Properti Sewaan Berbasis Web di Kabupaten Balangan.

## Cara penggunaan
1. Buka folder proyek yang memuat paket dokumen. Jika menyalin paket ke repo lain, bandingkan file sebelum menggantinya.
2. Baca `docs/BUSINESS_RULES.md` dan `docs/ERD.md`, khususnya asumsi A01–A06. Konfirmasi sebelum migrasi. Jangan jalankan instalasi sebelum pengguna mengizinkan.
3. Buka Codex dari root yang memiliki `AGENTS.md`. Gunakan prompt audit di `PROMPT_CODEX_RINGKAS.md` untuk pemeriksaan tanpa perubahan.
4. Lanjutkan satu gerbang pada `docs/IMPLEMENTATION_PLAN.md` setiap kali pengguna menyetujui.

## Status
- M0 audit dasar selesai; M1 pilihan maryUI selesai. Database MariaDB disetujui.
- M2 aturan utama disetujui; ERD/PRD/TRD baseline disusun, detail teknis menunggu konfirmasi.
- M3.1 mendapati paket dokumentasi dan skill proyek sudah ada di workspace. Git, scaffold aplikasi, manifest dependensi, dan migrasi belum tersedia saat audit. Bootstrap M4 menunggu izin.
- Stack M4 memakai Laravel 13 tanpa starter kit, Livewire 4, maryUI, Fortify tanpa registrasi publik, dan MariaDB. Lihat [TRD](docs/TRD.md) dan [handoff](docs/HANDOFF.md) untuk status lingkungan.
- Baseline UI per halaman menggunakan gambar referensi dan [DESIGN.md](DESIGN.md) sesuai [workflow UI](docs/UI_WORKFLOW.md). Playwright CLI 0.1.22 terdeteksi saat audit. Browser aplikasi belum diuji.
- Waterfall sementara, menunggu persetujuan dosen. Black Box Testing untuk penelitian; tidak ada hasil uji aplikasi saat ini.

## Sumber dan prioritas
Paket memperbarui tujuh berkas ZIP handoff awal, menggunakan HANDOFF_DEV_PROPERTI_SEWAAN_BALANGAN(1).md dan REVIEW_PRD_MVP_PROPERTI_BALANGAN_DRAFT.md serta keputusan percakapan 5 Desember 2026. Aturan bisnis yang disetujui di `docs/BUSINESS_RULES.md` menggantikan usulan lama yang bertentangan; detail skema di `docs/ERD.md`. Jangan menggunakan draft lama sebagai acuan implementasi.
