# Prompt Codex — satu tugas, hemat token
Bentuk: Tugas: ... Batasan: ... Selesai jika: ...; ideal 20–60 kata, maksimum 100 kecuali kompleks. Rujuk dokumen; jangan ulang stack. Laporan <=5 baris.

## Audit lingkungan (M3.1, tanpa perubahan)
> Audit root proyek, AGENTS.md, dokumen dan skill wajib sesuai docs/SKILLS.md. Cocokkan environment dengan handoff. Jangan instal atau ubah file. Laporkan blocker dan kesiapan maksimal 5 baris.

## Setelah izin tiap tahap
**Bootstrap:** Siapkan Laravel 13 tanpa starter kit, Livewire 4, maryUI dan Fortify tanpa registrasi publik sesuai TRD. Verifikasi koneksi MariaDB, login/logout, akses signup, build dan browser. Jangan buat modul bisnis.

**Migrasi:** Buat migrations dan seed sesuai ERD yang disetujui. Gunakan DB uji terpisah. Verifikasi FK, status dan constraint; jangan buat modul UI.

**UI:** Terapkan gambar referensi dan baseline DESIGN.md halaman [nama] sesuai docs/UI_WORKFLOW.md. Prioritaskan maryUI dan uji langsung dengan playwright-cli.

**Pengajuan:** Implementasikan F01 sesuai PRD dan aturan bisnis. Validasi foto dan ownership. Jalankan Feature tests serta browser.

**Review:** Implementasikan F03 sesuai BUSINESS_RULES.md. Pastikan transisi atomik, review dan public scope benar. Uji akses dan browser.

**Katalog:** Implementasikan F04–F05 per tugas kecil. Filter/pagination dan detail sesuai PRD; blokir URL/media nonpublik. Uji browser.

**Pembaruan:** Implementasikan F06 sesuai aturan persetujuan. Uji dua arah ketersediaan serta regresi publikasi di browser.

**Verifikasi:** Audit perubahan terakhir dengan verification-before-completion. Jalankan tes terkait dan playwright-cli untuk UI. Laporkan hasil aktual, bukan prediksi.
