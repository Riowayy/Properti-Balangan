# ERD v1.0 — baseline usulan sebelum migrasi

```mermaid
erDiagram
    USERS o|--o| PROPERTY_OWNERS : akun_opsional
    PROPERTY_OWNERS ||--o{ PROPERTIES : memiliki
    PROPERTY_CATEGORIES ||--o{ PROPERTIES : kategori
    PROPERTIES ||--o{ PROPERTY_IMAGES : foto
    PROPERTIES ||--o{ FACILITY_PROPERTY : fasilitas
    FACILITIES ||--o{ FACILITY_PROPERTY : digunakan
    PROPERTIES ||--o{ LISTING_REVIEWS : diperiksa
    USERS ||--o{ LISTING_REVIEWS : pemeriksa
    USERS ||--o{ PROPERTIES : membuat
    USERS ||--o{ PROPERTIES : memperbarui
```

8 tabel bisnis; tabel sesi/cache/migrasi bawaan Laravel terpisah. Semua ID dan FK BIGINT UNSIGNED, PK auto-increment kecuali pivot; timestamps sesuai Laravel. NOT NULL kecuali ditandai. Status dapat diimplementasikan sebagai enum PHP + string terkontrol/check constraint agar mudah dipelihara; tidak perlu enum SQL bila tidak diperlukan. Tipe status final mengikuti BR dan A05.

| Tabel | Atribut dan tipe |
|---|---|
| users | id PK; name VARCHAR(150); email VARCHAR(255) UNIQUE; password VARCHAR(255) hash; role VARCHAR(20) admin/owner; is_active BOOLEAN default true; remember_token nullable jika digunakan; created_at/updated_at |
| property_owners | id PK; user_id FK UNIQUE nullable; name VARCHAR(150); whatsapp_number VARCHAR(20) normalized; contact_consent_at TIMESTAMP nullable; contact_consent_note TEXT nullable (A04); timestamps |
| property_categories | id PK; name VARCHAR(100) UNIQUE; timestamps |
| properties | id PK; property_owner_id FK; property_category_id FK; title VARCHAR(150); description TEXT; district VARCHAR(100); village VARCHAR(100); address TEXT; rental_price DECIMAL(15,2); rental_period VARCHAR(20); payment_terms TEXT nullable (informasi saja); publication_status VARCHAR(24) default draft; availability_status VARCHAR(20) nullable; requested_availability_status VARCHAR(20) nullable; created_by FK users; updated_by FK users; published_at TIMESTAMP nullable; timestamps |
| property_images | id PK; property_id FK; image_path VARCHAR(255); sort_order INT UNSIGNED; UNIQUE(property_id,sort_order); timestamps |
| facilities | id PK; name VARCHAR(100) UNIQUE; timestamps |
| facility_property | property_id FK; facility_id FK; composite PK (property_id,facility_id) |
| listing_reviews | id PK; property_id FK; reviewed_by FK users; review_type VARCHAR(24) (owner_submission/admin_direct); decision VARCHAR(24) (approved/revision_required); notes TEXT nullable; permission_note TEXT nullable (wajib admin_direct menurut A04); previous_availability VARCHAR(20) nullable; proposed_availability VARCHAR(20) nullable; created_at TIMESTAMP |

## Integritas
- Satu akun owner paling banyak terhubung ke satu identitas; admin tidak terhubung sebagai owner. Satu identitas boleh tanpa akun; properti selalu wajib punya identitas pemilik. Pastikan role owner saat linking, cek keunikan dan transaksi atomik.
- Setiap properti punya satu kategori, 0..N foto/fasilitas/review; submit mensyaratkan foto sesuai A03. Master yang masih direferensikan tidak boleh dihapus; review tidak dapat diubah pemilik. FK RESTRICT untuk owner/category/users yang direferensikan; cascade untuk pivot/media metadata hanya bila deletion yang diotorisasi kelak diperlukan. Tidak ada UI hard delete di MVP.
- Draf boleh belum lengkap. Rancangan awal mewajibkan field inti non-null saat menyimpan draf, dengan validasi pengajuan mengikuti A03–A04 setelah dikonfirmasi. Jika pengguna menghendaki draf kosong, revisi nullable sebelum migrasi. Tidak membuat placeholder palsu.
- Semua pengajuan baru dan perubahan penawaran oleh pemilik wajib review admin. Saat pengajuan, simpan perubahan field/foto/pivot, set pending, dan simpan usulan availability secara atomik. Pending tidak editable pemilik. Approve: validasi ulang, terapkan requested jika ada, kosongkan requested, set published, catat review. Revisi: set revision_required, simpan alasan dan pertahankan status approved lama/usulan untuk koreksi. Admin direct: validasi, cek izin, set approved/published, kosongkan usulan, catat review. Gunakan lock/cek status untuk mencegah stale review. Jangan menimpa status lewat mass assignment.
- Public query: published AND available dengan scope yang sama untuk list, detail, dan foto. Tautan WA mengikuti izin pemilik (BR07). A04 masih mengusulkan izin kontak sebagai syarat tambahan untuk visibilitas penawaran. Ketersediaan approved belum menjamin keadaan aktual. `published_at` = waktu publikasi terakhir.
- Index awal: properties(publication_status,availability_status), category FK, owner FK, district/village, rental_period/rental_price; review(property_id,created_at); pivot PK dan index facility_id. Ukur query sebelum menambah index.
- Tidak perlu tabel versi lama/booking/transaksi. Riwayat review adalah keputusan dan catatan, bukan snapshot lengkap atau audit forensik semua data.

A01–A06 di BUSINESS_RULES.md masih usulan. Konfirmasi sebelum migrations; tipe dan atribut bisa disesuaikan tanpa mengubah aturan bisnis yang telah disetujui.
