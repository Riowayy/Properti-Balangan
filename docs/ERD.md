# ERD — skema M5.4.1 berdasarkan A01–A06

```mermaid
erDiagram
    USERS |o..o| PROPERTY_OWNERS : akun_opsional
    PROPERTY_OWNERS ||..o{ PROPERTIES : memiliki
    PROPERTY_CATEGORIES ||..o{ PROPERTIES : kategori
    DISTRICTS ||..o{ VILLAGES : mencakup
    VILLAGES ||..o{ PROPERTIES : lokasi
    PROPERTIES ||..o{ PROPERTY_IMAGES : foto
    PROPERTIES ||--o{ FACILITY_PROPERTY : fasilitas
    FACILITIES ||--o{ FACILITY_PROPERTY : digunakan
    PROPERTIES ||..o{ LISTING_REVIEWS : diperiksa
    USERS ||..o{ LISTING_REVIEWS : pemeriksa
    USERS ||..o{ PROPERTIES : membuat
    USERS ||..o{ PROPERTIES : memperbarui
    USERS |o..o{ PROPERTIES : soft_delete
```

Rancangan mencakup 10 tabel domain termasuk `users` yang sudah ada di scaffold Laravel. Tabel framework seperti sesi dan cache tetap terpisah. Pakai InnoDB dan `utf8mb4`. ID dan FK memakai `BIGINT UNSIGNED`. PK auto-increment kecuali pivot. Kolom wajib kecuali ditandai nullable. Gunakan enum PHP dengan kolom string dan CHECK untuk role, periode dan status. Bandingkan kode domain secara biner pada CHECK agar kolasi bawaan tidak menerima variasi kapitalisasi atau spasi.

| Tabel | Atribut dan tipe |
|---|---|
| users | id PK; name VARCHAR(150); email VARCHAR(255) UNIQUE, dinormalisasi; password VARCHAR(255) hash; role VARCHAR(20) `admin`/`owner`; is_active BOOLEAN default true; session_version BIGINT UNSIGNED default 0; kolom auth dan timestamps bawaan Laravel |
| property_owners | id PK; user_id FK users UNIQUE nullable; name VARCHAR(150); whatsapp_number VARCHAR(20) dinormalisasi; email VARCHAR(255) nullable; timestamps |
| property_categories | id PK; name VARCHAR(100) UNIQUE; catalog_key VARCHAR(30) UNIQUE nullable; icon VARCHAR(40) nullable; is_active BOOLEAN default false; timestamps |
| districts | id PK; code VARCHAR(20) UNIQUE dari data resmi Balangan; name VARCHAR(100); timestamps |
| villages | id PK; district_id FK districts; code VARCHAR(20) UNIQUE dari data resmi; name VARCHAR(100); type VARCHAR(10) `desa`/`kelurahan`; is_active BOOLEAN default true; timestamps |
| properties | id PK; property_owner_id FK property_owners; property_category_id FK property_categories; village_id FK villages; title VARCHAR(150); description TEXT; address TEXT; rental_price DECIMAL(15,0); rental_period VARCHAR(10) `monthly`/`yearly`; payment_terms TEXT nullable (informasi saja); publication_status VARCHAR(24) default `draft`; availability_status dan requested_availability_status VARCHAR(20) nullable; submission_version BIGINT UNSIGNED default 0; created_by dan updated_by FK users; published_at TIMESTAMP nullable; deleted_at TIMESTAMP nullable; deleted_by FK users nullable; timestamps |
| property_images | id PK; property_id FK properties; image_path VARCHAR(255) pada disk privat; sort_order TINYINT UNSIGNED; UNIQUE(property_id, sort_order); timestamps |
| facilities | id PK; name VARCHAR(100) UNIQUE; catalog_key VARCHAR(30) UNIQUE nullable; icon VARCHAR(40) nullable; is_active BOOLEAN default false; timestamps |
| facility_property | property_id FK properties; facility_id FK facilities; PK gabungan (property_id, facility_id) |
| listing_reviews | id PK; property_id FK properties; reviewed_by FK users; review_type VARCHAR(24) `owner_submission`/`admin_direct`; decision VARCHAR(24) `approved`/`revision_required`; submission_version BIGINT UNSIGNED nullable; UNIQUE(property_id, submission_version); notes TEXT nullable; previous_availability dan proposed_availability VARCHAR(20) nullable; created_at TIMESTAMP |

Kolom persetujuan pada `properties` semuanya nullable sebelum dicatat. Persetujuan penawaran memakai `publication_consent_at` (TIMESTAMP), `publication_consent_note` (TEXT), dan `publication_consent_revoked_at` (TIMESTAMP). Persetujuan kontak memakai `whatsapp_consent_at`, `whatsapp_consent_note`, `whatsapp_consent_revoked_at` dengan tipe yang sama, serta `whatsapp_consented_number` (VARCHAR(20)) sebagai bukti nomor yang disetujui.

## Constraint dan relasi

- **Spesifikasi kamar.** `properties.bedrooms` dan `properties.bathrooms` adalah `SMALLINT UNSIGNED NULL`. Data lama tetap NULL. Server memvalidasi bilangan bulat 0–65.535 untuk Rumah, Kos, dan Ruko. Pada Tanah, kedua kolom harus kosong lewat alur input dan pembacaan publik mengabaikannya.

- **Koordinat M5.7.7A.** `latitude` dan `longitude` DECIMAL(9,6) nullable. CHECK mewajibkan pasangan lengkap atau keduanya kosong, lintang ±90 dan bujur ±180. Persetujuan lokasi mempunyai `location_consent_at`, `location_consent_revoked_at` (TIMESTAMP nullable) dan `location_consent_note` (TEXT nullable). Pasangan DECIMAL(9,6) nullable `location_consented_latitude` dan `location_consented_longitude` mengikat persetujuan pada titik dan wajib cocok bila persetujuan tercatat. `location_is_demo` BOOLEAN default false hanya ditetapkan oleh seeder demo. Migrasi tidak mengisi koordinat lama.

- **Identitas dan wilayah.** FK unik yang nullable membatasi satu akun ke paling banyak satu identitas dan membolehkan pemilik tanpa akun. Policy dan service memeriksa role `owner` saat pengaitan. CHECK membatasi `is_active` pada akun dan desa/kelurahan ke 0 atau 1. Kode wilayah bertitik dibatasi ke awalan Balangan `63.11`. Tipe desa/kelurahan mengikuti digit awal segmen terakhir. Penawaran menyimpan `village_id` saja dan mengambil kecamatan dari `villages.district_id`. Saat alur input diimplementasikan, server memvalidasi pasangan wilayah dan pilihan aktif. FK `ON DELETE RESTRICT` mempertahankan relasi dengan penawaran terhapus.
- **Harga dan status.** Server menolak harga pecahan, nonpositif, atau melebihi kapasitas 15 digit sebelum penyimpanan. `DECIMAL(15,0)` menyimpan satu harga rupiah bulat per penawaran. CHECK memastikan `rental_price > 0`, periode `monthly` atau `yearly`, empat status publikasi dan dua nilai ketersediaan, termasuk di catatan review. Nilai NULL pada ketersediaan berarti belum ada nilai yang disetujui atau diusulkan. Status `published` memerlukan ketersediaan yang disetujui, `published_at`, waktu dan sumber kedua persetujuan, nomor yang disetujui, dan usulan ketersediaan yang kosong.
- **Persetujuan.** Gunakan CHECK untuk kelengkapan waktu, sumber dan nomor pada masing-masing catatan sesuai jenisnya. Waktu pencabutan memerlukan catatan persetujuan yang sudah ada. Service admin memvalidasi sumber yang tidak kosong dan kesesuaian nomor milik pemilik sebelum publikasi.
- **Foto.** CHECK membatasi `sort_order` dari 1 sampai 5 dan UNIQUE per penawaran mencegah urutan ganda. Pada submit dan publikasi, service memastikan 1–5 foto dengan urutan tanpa celah mulai 1. Foto urutan 1 adalah foto utama. Draf dapat memiliki nol foto dengan field inti dan alamat tetap valid.
- **Review.** CHECK membatasi tipe dan keputusan review. `owner_submission` wajib mencatat versi pengajuan sehingga UNIQUE membatasi satu keputusan per versi. `admin_direct` hanya mencatat keputusan `approved` dengan versi NULL. `revision_required` memerlukan alasan yang tidak kosong. Policy memeriksa bahwa pemeriksa adalah admin aktif.
- **Soft delete.** `deleted_at` dan `deleted_by` diisi bersamaan demi keterlacakan. Policy admin mengendalikan tindakan ini dan foreign key menjaga riwayat, metadata, dan relasi penawaran.

## Aturan transaksi dan visibilitas

- Saat pemilik submit, simpan perubahan dan status `pending` secara atomik, lalu naikkan `submission_version`. Wajib ada usulan ketersediaan jika nilai yang disetujui masih kosong. Saat admin memutuskan, kunci baris dan cocokkan versi yang diperiksa dengan versi terkini. Pada persetujuan, cek ulang foto dan persetujuan pemilik, terapkan ketersediaan yang diusulkan bila ada, kosongkan usulan, dan catat keputusan. Publikasi langsung admin tetap memerlukan kelengkapan dan kedua persetujuan.
- Gunakan satu scope publik untuk katalog, detail, foto, dan WhatsApp. Syaratnya `published`, `available`, `deleted_at` kosong, kedua persetujuan berlaku, dan nomor yang disetujui sama dengan WhatsApp pemilik saat ini. Saat nomor berubah, batalkan persetujuan kontak terkait secara atomik dengan perubahan nomor agar kembali ke nomor lama tetap membutuhkan persetujuan baru. Bukti pencabutan tetap tercatat. Waktu publikasi terakhir disimpan pada `published_at`.
- Index awal meliputi `properties(publication_status, availability_status, deleted_at)`, `properties(rental_period, rental_price)`, FK kategori/pemilik/desa, `villages(district_id, name)`, `listing_reviews(property_id, created_at)` dan index balik pivot berdasarkan fasilitas. Hindari duplikasi index FK yang sudah tercakup.

Migrasi M5.4.1 menambahkan skema domain dan memakai DDL MariaDB untuk mendefinisikan constraint, indeks, serta FK dalam satu pernyataan per tabel baru. Migrasi role berhenti jika tabel `users` berisi akun, sehingga role lama memerlukan klasifikasi eksplisit. Data master diterapkan pada M5.4.3. Model Eloquent, relasi, dan Policies minimum tersedia pada M5.5.2. P02 menerapkan scope publik pada katalog, detail, foto, dan kontak. Transaksi pengajuan dan pemrosesan unggahan foto mengikuti implementasi modul terkait. [Keputusan bisnis](BUSINESS_RULES.md) · [Constraint MariaDB](https://mariadb.com/docs/server/reference/sql-statements/data-definition/constraint)
