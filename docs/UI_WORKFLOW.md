# Workflow UI dari gambar referensi dan DESIGN.md

1. Tentukan halaman, aktor, tujuan, interaksi, dan state dari PRD serta aturan bisnis.
2. Tinjau gambar referensi bersama pengguna. Catat gambar, layout desktop/mobile, dan keputusan visual di [DESIGN.md](../DESIGN.md). Minta persetujuan baseline halaman sebelum implementasi.
3. Codex menerapkan baseline dengan Blade, Livewire 4, maryUI dan Tailwind. Gunakan data nyata, validasi server, Policies, dan state loading, error, serta kosong. Pertahankan baseline yang disetujui dan konfirmasikan perubahan visual yang diperlukan.
4. Ikuti [panduan skill](SKILLS.md) dan [rencana tes](TEST_PLAN.md). Uji UI terdampak dengan `playwright-cli` pada aplikasi lokal, termasuk interaksi, viewport relevan, dan error browser. Ambil snapshot DOM seperlunya. Screenshot hanya untuk kebutuhan yang diizinkan AGENTS.md.
