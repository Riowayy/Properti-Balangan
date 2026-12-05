---
name: reference-to-livewire
description: Gunakan saat menerapkan gambar referensi Balangan dan DESIGN.md yang disetujui ke Blade, Livewire 4, maryUI, dan Tailwind.
---
# Referensi visual ke Livewire

1. Ikuti [workflow UI](../../../docs/UI_WORKFLOW.md). Cocokkan gambar dengan baseline halaman yang disetujui di [DESIGN.md](../../../DESIGN.md).
2. Gunakan maryUI untuk komponen yang sesuai dan Tailwind untuk kebutuhan khusus. Ambil perilaku, akses dan data dari [PRD](../../../docs/PRD_MVP.md) serta [keputusan A01–A06](../../../docs/BUSINESS_RULES.md). Untuk form penawaran, reset pilihan desa/kelurahan saat kecamatan berubah dan tampilkan urutan foto utama. Lakukan validasi dan otorisasi di server. Gunakan Alpine bawaan Livewire.
3. Uji interaksi nyata, akses, error dan viewport relevan dengan `playwright-cli`. Gunakan `verification-before-completion` dan laporkan deviasi visual atau blocker sesuai AGENTS.md.
