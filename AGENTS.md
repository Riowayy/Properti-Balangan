# Instruksi Codex — Properti Sewaan Balangan

## Konteks dan batasan
Laravel 13 tanpa starter kit, PHP 8.5.12 lokal, Livewire 4, Blade, Tailwind 4, maryUI, daisyUI, Alpine bawaan Livewire, Fortify tanpa registrasi publik, MariaDB 10.11.16. Monolitik. Admin, pemilik (akun opsional, dibuat admin), calon penyewa publik. Bukan proyek Berkat Ikhtiar. Waterfall sementara; Black Box Testing penelitian.

## Sumber acuan
- `docs/HANDOFF.md`: konteks penelitian, fakta As-Is, audit lingkungan.
- `docs/BUSINESS_RULES.md`: aturan bisnis dan keputusan A01–A06.
- `docs/PRD_MVP.md`: scope dan acceptance criteria; `docs/ERD.md`: skema; `docs/TRD.md`: teknis.
- `docs/IMPLEMENTATION_PLAN.md`, `docs/UI_WORKFLOW.md`, `DESIGN.md`, `docs/TEST_PLAN.md`, `docs/SKILLS.md` sesuai tugas.
- Jika dokumen bertentangan, utamakan keputusan eksplisit pengguna, aturan bisnis, lalu spesifikasi terkait. Jangan menebak aturan penting.

## Eksekusi dan token
- Satu tugas/fitur per prompt. Baca file yang relevan saja; jangan muat seluruh skill. Perubahan minimal; prioritaskan konvensi Laravel, lean-code dan ponytail.
- Jangan membuat fitur, memasang package, mengubah konfigurasi global atau memulai fase tanpa izin. Audit awal read-only.
- Gunakan maryUI terlebih dahulu dan Tailwind untuk komponen khusus. Jangan menambah UI library.
- Layout publik P01–P06 memakai `x-public.header` dan `x-public.footer`. Definisikan tautan navigasi sekali di layout, pertahankan slot head, status route aktif, tema, dan menu seluler. Header dan footer publik tidak menyediakan aksi login/logout.
- Implementasikan UI dari gambar referensi dan `DESIGN.md` yang disetujui. Ambil aturan bisnis dan data dari spesifikasi terkait.
- Terapkan Policies pada semua akses privat dan mutasi Livewire, validasi server, CSRF, anti-IDOR/mass assignment, autentikasi dan pembatasan role. Jangan percaya ID/role/status dari klien.
- Publik hanya `published` AND `available`, belum dihapus, serta memiliki persetujuan publikasi dan WhatsApp yang berlaku. Terapkan pada katalog, URL langsung dan foto. Semua perubahan yang diajukan pemilik wajib review dan disembunyikan selama pemeriksaan atau revisi. Admin memublikasikan langsung setelah cek dan persetujuan tercatat. Soft delete penawaran khusus admin. Tidak ada hard delete penawaran via UI, booking, transaksi, chat, kontrak atau verifikasi legal otomatis.

P01 memakai maksimal enam penawaran terbaru melalui scope publik yang sama dengan P02/P03/P06. Fixture demo hanya publik saat `APP_ENV=local`. Kontak admin berasal dari `ADMIN_WHATSAPP_NUMBER` pada env lokal. Gunakan DB uji terisolasi untuk regresi dan lihat `docs/AUDIT_PUBLIC.md` untuk status audit P01-P06.

## Definition of done
- Gunakan skill sesuai `docs/SKILLS.md`; `verification-before-completion` wajib sebelum klaim selesai.
- Lint/format file berubah, jalankan tes relevan serta regresi akses/status minimal.
- Untuk setiap fitur UI/alur browser terdampak, WAJIB jalankan aplikasi lokal dan gunakan skill `playwright-cli` langsung pada browser. Uji interaksi nyata, hasil, hak akses, error, responsivitas yang relevan. Pemeriksaan kode saja bukan bukti.
- Jika browser tidak dapat diuji, laporkan blocker dan status belum terverifikasi; jangan klaim selesai. Tugas non-UI cukup verifikasi sesuai tugas.
- Snapshot DOM seperlunya, jangan menghasilkan paket screenshot/video/log otomatis. Screenshot hanya untuk permintaan, baseline visual, diagnosis bug atau bukti akademik yang disepakati. Tutup sesi browser. Gunakan data uji, jangan menyimpan rahasia.
- Laporan akhir maksimal 5 baris: perubahan, file, tes aktual, status browser, blocker/risiko. Jangan mengulang prompt.
