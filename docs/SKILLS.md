# Skill Codex dan penggunaan

## 12 skill global (file SKILL.md terdeteksi menurut terminal pengguna)
| Skill | Kapan digunakan |
|---|---|
| lean-code | Implementasi/refactor, kesederhanaan |
| ponytail | Hindari overengineering |
| antislop | Core untuk UI/copy/comment yang relevan, bukan backend-only |
| antislop-ui | Layout, warna, komponen dan interaksi; bersama core |
| antislop-human | Aksesibilitas; bersama core |
| antislop-layoutmobile | Responsivitas; bersama core |
| emil-design-eng | Detail interaksi UI |
| design-taste-frontend | Kualitas visual |
| frontend-design | Desain/implementasi frontend |
| impeccable | Audit/polish UI |
| verification-before-completion | Wajib sebelum klaim pekerjaan selesai |
| playwright-cli | Wajib pengujian browser semua fitur UI/alur terdampak |

Lokasi global: %USERPROFILE%/.agents/skills. Audit M3.1 menemukan 12 file SKILL.md dan mengonfirmasi Playwright CLI 0.1.22 lewat `--version`. Pengujian aplikasi belum dijalankan. Baca SKILL.md yang relevan dan laporkan jika skill wajib tidak ditemukan. Global skills yang tersedia tetapi opsional: php-development, database-schema-designer, mysql, security-best-practices, systematic-debugging, code-review, clean-code, testing-strategy, webapp-testing.

## Project skills (di paket .agents/skills)
- [rental-offer-workflow](../.agents/skills/rental-offer-workflow/SKILL.md) untuk pengajuan, review, publikasi, kepemilikan dan ketersediaan.
- [reference-to-livewire](../.agents/skills/reference-to-livewire/SKILL.md) untuk menerapkan gambar referensi dan DESIGN.md ke Blade/Livewire/maryUI.

## Strategi lean
Backend: lean-code/ponytail + rental-offer-workflow bila relevan. UI: pilih frontend-design atau design-taste-frontend, emil-design-eng jika interaksi, antislop + subskill yang sesuai, reference-to-livewire saat implementasi baseline, impeccable saat audit. Muat skill sesuai tugas. Gunakan verification-before-completion dan uji browser UI dengan playwright-cli. Ikuti aturan bisnis, keamanan dan desain yang disepakati.
